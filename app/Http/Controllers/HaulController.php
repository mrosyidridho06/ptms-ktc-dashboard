<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposal;
use App\Models\HaulMonitor;
use App\Models\Views\HaulMonitorView;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use DB;
use App\Models\UnitHouler;
use App\Models\Person;
use App\Models\Setup;
use App\Models\SetupUnit;
use App\Models\Problem;
use App\Models\ProductivityProblem;
use App\Models\FrontLoading;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class HaulController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $setups = Setup::getLatestByDate()->paginate(10);

        return view('pages.haul-monitor.index', [
            'disposals' => Disposal::all(),
            'setups' => $setups
        ]);
    }

    public function monitor(Request $request, $disposal)
    {
        $setup = Setup::getLatestByShift($disposal);
        if($request->ajax()){
            return $this->getDatatable($request, $setup);
        }

        // $setup = Setup::getLatest($disposal)->first();
        if(!$setup){
            if(auth()->user()->hasRole('manager')){
                return redirect()->route('haul-monitor.setup-not-found', $disposal);
            }

            return redirect()->route('haul-monitor.setup', $disposal);
        }

        return view('pages.haul-monitor.monitor', [
            'disposal' => $disposal,
            'disposals' => Disposal::all(),
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first(),
            'setup' => $setup,
            'houlers' => UnitHouler::has('tags')->get()
        ]);
    }
    
    public function indexSetup(Disposal $disposal)
    {
        if(Setup::getLatestByShift($disposal)){
            return redirect()->route('haul-monitor.monitor', $disposal->id);
        }

        $houlers = UnitHouler::has('tags')->get();
        $supervisors = Person::position('supervisor')->get();
        $foremans = Person::position('foreman')->get();
        $latest = Setup::getLatest($disposal)->first();
        $checkFrontLoading = \App\Models\FrontLoading::where('disposal_id', $disposal->id)->count();
        
        
        return view('pages.haul-monitor.setup', compact('disposal', 'houlers', 'supervisors', 'foremans', 'latest', 'checkFrontLoading'));
    }

    public function storeSetup(Disposal $disposal, Request $request)
    {
        if($request->has('sync') && $request->has('setup_id')){
            $setup = Setup::find($request->setup_id);
            $message = 'Sinkronisasi Berhasil';
            $status = 200;

            if($setup->sync_status == 0){
                $setup->synchronize();
    
                if($setup->sync_status == 0){
                    $message = 'Sinkronisasi Gagal : ' . $setup->sync_message;
                    $status = 422;
                }
            }
            
            return response()->json(compact('message'), $status);
        }

        $validate = $this->validateSetup($request);
        
        if(!$validate['status']){
            return response()->json($validate, 422);
        }
        

        if($request->check == "true"){
            $totalUnitTag = UnitHouler::has('tags')->count();
            $result = $totalUnitTag - count($request->units);
            
            if($result !== 0){
                return response()->json([
                    'check' => true,
                    'message' => "Ada {$result} unit yang belum ditambahkan, Anda yakin akan melanjutkan ?"
                ]);
            }
        }
        
        $setup = Setup::whereDate('date', now()->format('Y-m-d'))
                      ->where('disposal_id', $request->disposal_id)
                      ->where('shift', strtolower($request->shift));

        if($setup->exists()){
            return response()->json([
                'message' => 'Tidak bisa setup lagi, sudah disetup!, Silahkan buka kembali halaman monitor'
            ], 422);
        }
        
        $setup = new Setup;
        $setup->createSync($request->all());

        return response()->json([
            'data' => $request->all(),
            'check' => false,
            'message' => 'Berhasil disetup'
        ]);
    }

    public function updateSetup(Disposal $disposal, Request $request, Setup $setup_id)
    {
        $validate = $this->validateSetup($request, true);
        
        if(!$validate['status']){
            return response()->json($validate, 422);
        }

        $setup_id->updateSync($request->all());
        
        return response()->json([
            'data' => $request->all(),
            'message' => 'Setup berhasil disimpan'
        ], 200);
    }
    
    public function detailSetup(Request $request, $disposal, $setup_id)
    {
        $setup = Setup::with('units')->where('id', $setup_id)->first();

        if($request->ajax()){
            if($request->has('datatable')){
                return $this->getDatatable($request, $setup);
            }
            return $setup;
        }


        return view('pages.haul-monitor.setup-detail', [
            'disposal' => $disposal,
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first(),
            'setup' => $setup,
            'houlers' => UnitHouler::has('tags')->get()
        ]);
    }

    public function latestSetup($disposal)
    {
        return Setup::with(['units' => function($unit){
            $unit->with('houler')->where('status', 1);
        }])->getLatest($disposal)->first();
    }

    public function validateSetup($request, $unitonly = false)
    {
        $fails_require = [];
        $fails_unit_require = [];
        $fails_drivers = [];
        $fails_operators = [];
        $message = [];
        $status = 1;

        if(!$unitonly){
            $required = [
                'disposal_id' => 'Disposal',
                'foreman_id' => 'Foreman',
                'supervisor_id' => 'Supervisor',
                'units' => 'Unit'
            ];

            foreach($required as $key => $name){
                if(empty($request->{$key})){
                    array_push($fails_require, $name);
                }
            }

            if(count($fails_require)){
                $status = 0;
                $msg = implode(', ', $fails_require) . '  tidak boleh kosong';
                array_push($message, $msg);
            }
        }

        
        if($request->has('units')){
            $fails_drivers = collect($request->units)->where('is_transfer', 0)->Where('status', 1)->duplicates('driver_id')->toArray();
            // return ['status' => 0, 'message' => $fails_drivers];
            $unit_require = [
                // 'driver_id' => 'Driver',
                'loader_id' => 'Unit Loader',
                'operator_id' => 'Operator',
                'front_loading_id' => 'Front Loading'
            ];

            foreach($request->units as $unit){
                foreach($unit_require as $key => $name){
                    if(empty($unit[$key])){
                        array_push($fails_unit_require, $name);
                        break;
                    }
                }
            }

            $loaders = collect($request->units)->groupBy('loader_id');
            foreach($loaders as $units){
                $operators = collect($units)->unique('operator_id');

                if(count($operators) > 1){
                    array_push($fails_operators, $operators);
                }
            }
        }
        
        if(count($fails_drivers)){
            $status = 0;
            array_push($message, '1 Driver hanya untuk 1 unit houler');
        }

        if(count($fails_operators)){
            $status = 0;
            array_push($message, '1 Operator hanya untuk 1 unit loader');
        }

        if(count($fails_unit_require)){
            $status=0;
            array_push($message, implode(', ', $fails_unit_require).' tidak boleh kosong');
        }

        return ['status' => $status, 'message' => implode(' dan', $message)];

    }

    public function notfoundSetup(Disposal $disposal)
    {
        $setup = Setup::getLatestByShift($disposal);
        if($setup){
            return redirect()->route('haul-monitor.monitor', $disposal);
        }

        return view('pages.haul-monitor.setup-not-found');
    }

    public function validateRequestProblem($request)
    {
        $rules = [
            'hour_awal' => 'required|date_format:H:i',
            'hour_akhir' => 'nullable|date_format:H:i',
        ];

        $messages = [
            'hour_awal.required' => 'Jam Awal wajib diisi',
            'hour_awal.date_format' => 'Format Jam Awal Tidak Sesuai',
            'hour_akhir.date_format' => 'Format Jam Akhir Tidak Sesuai',
        ];

        return Validator::make($request->all(), $rules, $messages);
    }

    public function addProblem(Disposal $disposal, Setup $setup_id, Request $request)
    {
        $units = \App\Models\UnitHouler::where('id', '!=', $request->get('houler'))->has('tags')->get();
        $problems = \App\Models\Problem::all();
        $setup = $setup_id;
        $setupunit = $setup->units()->where('houler_id', $request->get('houler'))->first();
        $loaders = $setup->getLoaders();
        return view('pages.haul-monitor.add-problem', compact('disposal', 'setup' ,'units', 'problems', 'setupunit', 'loaders'));
    }
    
    public function storeProblem(Disposal $disposal, Setup $setup_id, Request $request)
    {
        $validator = $this->validateRequestProblem($request);
        
        if($validator->fails()){
            Log::info($validator->messages());
            return response()->json([
                'message' => 'Error Input'
            ], 422);
        }

        $problem = new ProductivityProblem;
        $problem->addProblem($request, $setup_id);

        return response()->json([
            'message' => 'Berhasil ditambahkan'
        ]);
    }

    public function updateProblem(Disposal $disposal, Setup $setup_id, ProductivityProblem $problem, Request $request)
    {

        $validator = $this->validateRequestProblem($request);
        
        if($validator->fails()){
            return response()->json([
                'message' => 'Error Input'
            ], 422);
        }

        $problem->updateProblem($request, $setup_id);

        return response()->json([
            'message' => 'Berhasil diperbarui'
        ]);
    }
    
    public function deleteProblem(Disposal $disposal, Setup $setup_id, ProductivityProblem $problem, Request $request)
    {
        $problem->delete();
        return response()->json([
            'message' => 'Berhasil dihapus'
        ]);
    }
    
    public function laporan(Request $request)
    {
        return view('pages.report.hourly', [
            'disposals' => Disposal::all(),
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first()
        ]);
    }
    
    public function getDatatable($request,$setup = null, $shift = null)
    {
        $date = $setup->date ?? now();
        $selected_disposal= request()->disposal ? Disposal::find(request()->disposal) : Disposal::first();
        if(request()->query('report')){
            $query = new HaulMonitorView;
        }else{
            $query = HaulMonitorView::where('setup_id', $setup->id);
        }

        if(request()->has('filters')){
            $query = $query->filters(request()->query('filters'))->orderBy('date_in_disposal', 'DESC');
        }else {
            $query = $query->where('disposal_id', $selected_disposal->id)->orderBy('date_in_disposal', 'DESC')->orderBy('time', 'DESC');
        }

        if($shift){
            $query->where('shift', $shift);
        }

        $datatable = Datatables::of($query)->addIndexColumn();

        $queryDT = $datatable->getQuery();
        $additional = [
            'aggr' => [
                'total_ritasi' => $queryDT->count('id'),
                'total_produksi' => $queryDT->sum('vessel'),
                'total_distance' => (int) $queryDT->avg('distance')
            ]
        ];
        return $datatable->with($additional)->make(true);
    }

    public function getAggr(Request $request)
    {   
        // if(!$request->ajax()) abort(404);
        $data = HaulMonitor::aggr($request);

        return response()->json([
            'total' => count($data),
            'data' => $data,
            'aggr' => [
                'ritasi' => $data->sum('ritasi'),
                'loaded' => $data->sum('loaded')
            ],
        ]);
    }

    public function updateAPI(Request $request)
    {
        $rules = array_fill_keys(['distance', 'frontLoading', 'loader', 'operator', 'vessel','distance'], 'required');
        $validator = \Validator::make($request->all(), $rules);
        $response_error = response()->json(['message' => 'Silahkan isi inputan yang tersedia'], 422);
        if($validator->fails()){
            return $response_error;
        }

        $monitors = HaulMonitor::where('setup_id', $request->setup_id);
        $front_loading = FrontLoading::find($request->frontLoading);
        $attributes = [
            'pit' => (string) $front_loading->pit,
            'blok' => (string) $front_loading->blok,
            'distance' => $request->distance,
            'loader_id' => $request->loader,
            'operator_id' => $request->operator,
            'vessel' => $request->vessel
        ];

        if(!(int )$request->all_unit){
            if(count($request->houler) <= 1 && empty($request->driver)){
                return $response_error;
            }

            if(count($request->houler) == 1){
                $attributes['driver_id'] = $request->driver;
            }
            
            $monitors = $monitors->where(function($model)use($request){
                foreach($request->houler as $houler){
                    $model->orWhere('houler_id', $request->houler);
                }
            });
        }
        
        
        if($request->hour_awal || $request->hour_akhir){
            $shift = get_shift();
            try {
                $range_times = [Carbon::parse($shift->start), Carbon::parse($shift->end)];

                if($request->hour_awal){
                    $range_times[0] = Carbon::parse($request->hour_awal);
                }

                if($request->hour_akhir){
                    $range_times[1] = Carbon::parse($request->hour_akhir);
                }

            } catch (\Throwable $th) {
                return response()->json([
                    'message' => 'Format Jam Salah!'
                ], 422);
            }

            // if($shift->name == 'Day'){
                $monitors = $monitors->whereBetween('time', $range_times);
            // }else{
            //     $monitors = $monitors->where(function($query){
            //         $soreKeMalam = [
            //             Carbon::parse($request->hour_awal),
            //             Carbon::parse('12:00')
            //         ];

            //         $malamKePagi = [
            //             Carbon::parse('01:00'),
            //             Carbon::parse($request->hour_akhir)
            //         ];

            //         $query->whereBetween('time', $soreKeMalam)->orWhereBetween('time', $malamKePagi);
            //     });
            // }
        }

        $updated = $monitors->update($attributes);

        return response()->json(['message' => $updated . ' data berhasil diedit !'], 200);
    }
}
