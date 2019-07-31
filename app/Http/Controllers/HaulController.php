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

    public function laporan(Request $request)
    {
        return view('pages.report.hourly', [
            'disposals' => Disposal::all(),
            'selected_disposal' => $request->disposal ? Disposal::find($request->disposal) : Disposal::first()
        ]);
    }
    
    public function getDatatable()
    {
        if(!request()->ajax()){
            abort(404);
        }
        
        // return Datatables::of(HaulMonitor::orderBy('date_in_disposal', 'DESC')->whereDate("date_in_disposal", now()))
        return Datatables::of(HaulMonitor::orderBy('date_in_disposal', 'DESC'))
                         ->addIndexColumn()
                         ->addColumn('unit_name', function ($haul) {
                            return $haul->unit->name ?? '';
                        })
                         ->addColumn('disposal_name', function ($haul) {
                            return $haul->disposal->name ?? '';
                         })
                         ->rawColumns(['unit_name', 'disposal_name'])
                         ->make(true);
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
