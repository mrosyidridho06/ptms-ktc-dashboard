<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Views\TotalDailyProduction;
use App\Models\Setup;
use App\Models\Shift;
use App\Models\UnitHouler;
use App\Models\UnitLoader;
use App\Models\HaulMonitor;
use DB;
use App\Models\Disposal;
use App\Models\ProductivityProblem;
use Yajra\DataTables\DataTables;

class RecordDailyController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            return $this->getDatatableDaily($request);
        }

        return view('pages.report.daily', [
            'disposals' => Disposal::all(),
            'selected_disposal' => Disposal::first(),
        ]);

        // $data = new TotalDailyProduction;
        // if($date = request()->query('date')){
        //     $date = explode(' - ', $date);
        //     $date = [
        //         \Carbon\Carbon::parse($date[0]),
        //         \Carbon\Carbon::parse($date[1]),
        //     ];

        //     $data = $data->whereBetween('date', $date);
        // }

        // $disposal_id = request()->query('disposal', Disposal::first()->id);
        // $data->where('disposal_id', $disposal_id);
        
        // return view('pages.report.daily', [
        //     'data' => $data->paginate(),
        //     'disposals' => Disposal::all(),
        //     'selected_disposal' => Disposal::find($disposal_id),
        //     'selected_date' => $date
        // ]);
    }

    public function getDatatableDaily(Request $request)
    {
        $data = TotalDailyProduction::filters($request);
        $datatables = DataTables::of($data)
                                ->addIndexColumn()
                                ->addColumn('action', function($row) {                  
                                    $route = '/report/daily/' . $row->date . '/produksi?' . $row->disposal_id;
                                    return '<a href="' . $route . '" class="btn btn-sm btn-primary">Detail</a>';  
                                })
                                ->rawColumns(['action']);
        
        return $datatables->make(true);
    }

    public function detail($date, $type_of_detail)
    {
        $setups = Setup::withCount('units')->where('date', $date)->where('disposal_id', request()->query('disposal', 1))->get();
        $disposal = Disposal::find(request()->query('disposal', 1));
        $shifts = Shift::all();

        // ambil data monitor berdasarkan setup lalu digroup berdasarkan houler id dan setup id
        // setelah di get akan return collection, https://laravel.com/docs/5.8/collections
        // digroup lagi berdasarkan setup_id (shift), agar mempermudah di view (blade)
        $monitorsByShift = HaulMonitor::whereIn('setup_id', $setups->pluck('id'))
                                    ->select('*')
                                    ->addSelect(DB::raw('HOUR(time) as jam'))
                                    ->addSelect(DB::raw('COUNT(id) as total_ritasi'))
                                    ->addSelect(DB::raw('SUM(vessel) as total_produksi'))
                                    ->groupBy('houler_id', 'loader_id', DB::raw('HOUR(time)'))
                                    ->orderBy('loader_id')
                                    ->orderBy('houler_id')
                                    ->get()
                                    ->groupBy('setup_id');


        $problems = ProductivityProblem::whereIn('setup_id', $setups->pluck('id'))
                                        ->select('*')
                                        ->addSelect(DB::raw('HOUR(hour_awal) as jam_awal'))
                                        ->get();

        return view('pages.report.daily-detail', compact('setups', 'shifts', 'date', 'type_of_detail' ,'disposal', 'monitorsByShift', 'problems'));
    }

    public function problem(Request $request, $data)
    {
        if($request->unit_category == 'houler'){
            $model = new UnitHouler;
        }else{
            $model = new UnitLoader;
        }
        return $model->find($request->unit_id)->problems($request->setup, \Carbon\Carbon::parse($request->hour))->get();
    }

    public function getData(Request $request, $date)
    {
        $shifts = Shift::all();
        $setups = Setup::where('date', $date)->where('disposal_id', $request->query('disposal_id', 1));

        $setups = $setups->get();
        $data = [];
        foreach($shifts as $shift){
            $setup = $setups->where('shift', strtolower($shift->name))->first();
            $shift_name = strtolower($shift->name);

            if(empty($setup)){
                $data[$shift_name] = [];
                continue;
            }
            $monitors = DB::connection('mysql_views')->table('haul_monitors')->where('setup_id', $setup->id);

            $loaders = HaulMonitorView::getLoaders($setup->id);
            foreach($loaders as $loader){
                $loader->units = HaulMonitorView::getUnitByLoader($setup->id, $loader->id);
            }

            $data[$shift_name] = $loaders;
        }
        return $data;
    }
    
    public function grafik(Request $request, $date)
    {
        $data = [];
        $setups = Setup::where('date', $date)->get();
        $index = 0;
        $shifts  = Shift::all();
        $list_clocks = [];

        if($request->query('shift') && $request->houler_id){
            $shifts = $shifts->where('name', ucwords($request->shift));
        }
        
        foreach($shifts as $shift){
            $setup = $setups->where('shift', strtolower($shift->name))->first();
            $model = $setup;
            $start = \Carbon\Carbon::parse($shift->start);
            $end = \Carbon\Carbon::parse($shift->end);

            if($start->gte($end)){
                $end = $end->addDays();
            }
            $diff = $start->diffInHours($end);
            $data[$index] = $setup ? $setup->toArray()  : ['shift' => strtolower($shift->name)];

            $list_clocks = [];

            for ($i=0; $i<$diff; $i++) { 
                $hour_awal = ($i == 0 ? $start : $start->addHours());
                array_push($list_clocks, $hour_awal->format('H:i'));
            }
            $data[$index]['clocks'] = $list_clocks;

            if($model->units ?? []){
                $units = $model->units;

                if($loader_id = request()->query('loader_id')){
                    $units = $units->where('loader_id', $loader_id);
                }
                
                if($houler_id = array_filter($request->query('houler_id', []))){
                    if($setup->id){
                        $units = $units->filter(function($unit)use($houler_id){
                            $status = false;
                            foreach($houler_id as $houler){
                                if($unit->houler_id == $houler){
                                    $status = true;
                                    break;
                                }
                            }

                            return $status;
                        });
                    }
                }   
                
                foreach($units as $unit){
                    foreach($list_clocks as $hour_awal) { 
                        $hour_awal = \Carbon\Carbon::parse($hour_awal);
                        $data[$index]['data'][$unit->houler_id][$hour_awal->format('H:i')] = [
                            'total_ritasi' => $unit ? (int) $unit->getTotalRitasi($hour_awal) : 0,
                            'total_produksi' => $unit ? (int) $unit->getTotalProduksi($hour_awal) : 0
                        ];
                    }
                }
            }else{
                $data[$index]['data'] = [];
            }
            

            $index++;
        }
        return $data;
    }
}
