<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\Views\ReportHourly;
use App\Models\Disposal;
use App\Models\HaulMonitor;
use App\Models\Area;
use App\Exports\ReportHourlyExport;
use App\Exports\ReportTimesheetExport;
use App\Models\UnitHouler;
use App\Models\UnitLoader;
use App\Models\Views\HaulMonitorView;
use App\Models\Person;
use App\Models\FrontLoading;
use App\Exports\SummaryExport;
use App\Models\Setup;
use App\Models\Views\TotalDailyProduction;
use App\Models\Shift;
 
class ReportController extends Controller
{
    public function hourly(Request $request)
    {
        if($request->ajax()){
            return $this->getDatatableHourly();
        }

        if($request->has('export')){
            return $this->export('hourly', $request->export);
        }

        $data = [
            'disposals' => Disposal::all(),
            'loaders' => UnitLoader::all(),
            'operators' => Person::position('operator')->get(),
            'pits' => FrontLoading::getPIT(),
            'bloks' => FrontLoading::getBLOK()
        ];
        
        return view('pages.report.hourly', $data);
    }

    public function getDatatableHourly()
    {
        $query = ReportHourly::filters(request()->filters);
        $datatable =  Datatables::of($query)->addIndexColumn();
        $queryDT = $datatable->getQuery();
        $additional = [
            'aggr' => [
                'total_ritasi' => $queryDT->sum('ritasi'),
                'total_produksi' => $queryDT->sum('bcm'),
                'total_distance' => (int) $queryDT->avg('distance')
            ]
        ];

        return $datatable->with($additional)->make(true);
    }

    public function export($type = 'hourly', $document='xlsx')
    {
        if($type=='hourly'){
            return (new ReportHourlyExport)->download('report_'.now()->format('d-M-Y_H-i-s'). '.'.$document);
        }else {
            return (new ReportTimesheetExport)->download('report_'.now()->format('d-M-Y_H-i-s'). '.'.$document);
        }
    }

    public function hourlyDetail(Request $request)
    {
        if(!$request->ajax() && (!$request->has('houler_id') || !$request->has('date_in_disposal') || !$request->has('time') || !$request->has('disposal_id'))) {
            abort(404);
        }
        $details = HaulMonitorView::where('houler_id', $request->houler_id)
            ->where('disposal_id', $request->disposal_id)
            ->where('pit', $request->pit)
            ->where('blok', $request->blok)
            ->where(\DB::raw('HOUR(time)'), $request->time)
            ->where('date_in_disposal', $request->date_in_disposal)
            ;

        return Datatables::of($details)->addIndexColumn()->make(true);
    }
    
    public function timesheet(Request $request)
    {
        if($request->ajax()){
            return $this->getDatatableTimesheet();
        }

        if($request->has('export')){
            return $this->export('timesheet', $request->export);
        }
        $data = [
            'disposals' => Disposal::all(),
            'loaders' => UnitLoader::all(),
            'operators' => Person::position('operator')->get(),
            'pits' => FrontLoading::getPIT(),
            'bloks' => FrontLoading::getBLOK()
        ];
        return view('pages.report.timesheet', $data);
    }

    public function getDatatableTimesheet()
    {

        return Datatables::of(HaulMonitor::filters(request()->query('filters'))->orderBy('date_in_disposal', 'DESC'))
                         ->addIndexColumn()
                         ->addColumn('operator_name', function ($haul) {
                            return $haul->operator->ma ?? '';
                        })
                        ->addColumn('driver_name', function ($haul) {
                           return $haul->driver->name ?? '';
                       })
                         ->addColumn('disposal_name', function ($haul) {
                            return $haul->disposal->name ?? '';
                         })
                         ->rawColumns(['unit_name', 'disposal_name'])
                         ->make(true);
    }

    public function summary(Request $request)
    {
        if($request->query('export')){
            return $this->summaryExport();
        }
        $model = new Person;
        if($name = $request->query('name')){
            $model = $model->where('name','like', '%'.$name.'%');
        }

        $persons = $model->get();

        return view('pages.report.summary', compact('persons'));
    }

    public function summaryExport()
    {
        return (new SummaryExport)->download('summary_'.now()->format('d-M-Y_H-i-s'). '.xlsx');        
    }

    public function daily()
    {
        $data = new TotalDailyProduction;
        if($date = request()->query('date')){
            $date = explode(' - ', $date);
            $data = $data->whereBetween('date', [
                \Carbon\Carbon::parse($date[0]),
                \Carbon\Carbon::parse($date[1]),
            ]);
        }
        
        return view('pages.report.daily', [
            'data' => $data->paginate(),
            'disposals' => Disposal::all()
        ]);
    }

    public function dailyDetailProduksi($date)
    {
        $setups = Setup::where('date', $date)->get();
        $shifts = Shift::all();
        return view('pages.report.daily-detail-prod', compact('setups', 'shifts', 'date'));
    }

    public function dailyDetailRitase($date)
    {
        $setups = Setup::where('date', $date)->get();
        $shifts = Shift::all();
        return view('pages.report.daily-detail-ritase', compact('setups', 'shifts', 'date'));
    }

    public function dailyData(Request $request, $date)
    {
        $data = [];
        $setups = Setup::where('date', $date)->get();
        $index = 0;
        $shifts  = Shift::all();

        if($request->query('shift') && $request->houler_id){
            $shifts = $shifts->where('name', ucwords($request->shift));
        }
        
        foreach($shifts as $shift){
            $setup = $setups->where('shift', strtolower($shift->name))->first();
            $model = $setup;
            $start = \Carbon\Carbon::parse($shift->start);
            $end = \Carbon\Carbon::parse($shift->end);
            $list_clocks = [];

            if($start->gte($end)){
                $end = $end->addDays();
            }
            $diff = $start->diffInHours($end);
            $data[$index] = $setup ? $setup->toArray()  : ['shift' => strtolower($shift->name)];
            if($houler_id = $request->query('houler_id')){
                $model = $model ? $setup->units()->where('houler_id', $houler_id)->first() : $setup;
            }

            for ($i=0; $i<$diff; $i++) { 
                $hour_awal = ($i == 0 ? $start : $start->addHours());

                
                $data[$index]['data'][$hour_awal->format('H:i')] = [
                    'total_ritasi' => $model ? (int) $model->getTotalRitasi($hour_awal) : 0,
                    'total_produksi' => $model ? (int) $model->getTotalProduction($hour_awal) : 0
                ];
            }
            // $dataset = $data[$index]['datasets'][];
            // $dataset['label']
            $index++;
        }

        return $data;
    }
}
