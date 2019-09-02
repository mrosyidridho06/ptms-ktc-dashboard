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
        if(request()->ajax()){
            return $this->getDatatable();
        }

        return view('pages.haul-monitor.index', [
            'disposals' => Disposal::all(),
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first()
        ]);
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
        
        $datatable = Datatables::of(HaulMonitor::where('disposal_id', $selected_disposal->id)->whereDate('date_in_disposal', now())->orderBy('date_in_disposal', 'DESC'))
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
                'total_distance' => $queryDT->sum('distance')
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
