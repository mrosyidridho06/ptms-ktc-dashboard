<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposal;
use App\Models\HaulMonitor;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use DB;

class HaulController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {   
        return view('pages.haul-monitor.index', [
            'disposals' => Disposal::all(),
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first()
        ]);
    }

    public function monitor(Request $request, $disposal)
    {
        if($request->ajax()){
            return $this->getDatatable();
        }

        // return redirect()->route('haul-monitor.setup', $disposal);

        return view('pages.haul-monitor.monitor', [
            'disposals' => Disposal::all(),
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first()
        ]);
    }
    
    public function setup(Disposal $disposal)
    {
        return view('pages.haul-monitor.setup', compact('disposal'));
    }

    public function laporan(Request $request)
    {
        return view('pages.report.hourly', [
            'disposals' => Disposal::all(),
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first()
        ]);
    }
    
    public function getDatatable()
    {
        $selected_disposal= request()->disposal ? Disposal::find(request()->disposal) : Disposal::first();
        
        if(request()->has('filters')){
            $query = HaulMonitor::filters(request()->query('filters'))->where('disposal_id', $selected_disposal->id)->orderBy('date_in_disposal', 'DESC');
        }else {
            $query = HaulMonitor::where('disposal_id', $selected_disposal->id)->whereDate('date_in_disposal', now())->orderBy('date_in_disposal', 'DESC');
        }
        $datatable = Datatables::of($query)
                         ->addIndexColumn()
                         ->addColumn('unit_name', function ($haul) {
                            return $haul->unit->name ?? '';
                        })
                        ->addColumn('unit_code', function ($haul) {
                           return $haul->unit->code ?? '';
                       })
                         ->addColumn('disposal_name', function ($haul) {
                            return $haul->disposal->name ?? '';
                         })
                         ->rawColumns(['unit_name', 'disposal_name']);

        $queryDT = $datatable->getQuery();
        $additional = [
            'aggr' => [
                'total_ritasi' => $queryDT->count('id'),
                'total_produksi' => $queryDT->sum('loaded'),
                'total_distance' => (int) $queryDT->avg('distance')
            ]
        ];
        return $datatable->with($additional)->make(true);
    }

    public function getAggr(Request $request)
    {   
        if(!$request->ajax()) abort(404);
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
}
