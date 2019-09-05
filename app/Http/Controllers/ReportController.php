<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\Views\ReportHourly;
use App\Models\Disposal;
use App\Models\HaulMonitor;
use App\Models\Area;
use App\Exports\ReportHourlyExport;
use App\Models\Unit;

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

        return view('pages.report.hourly', [
            'disposals' => Disposal::all(),
            'areas' => Area::all()
        ]);
    }

    public function getDatatableHourly()
    {
        $query = ReportHourly::filters(request()->query('filters'));
        $datatable =  Datatables::of($query)->addIndexColumn();
        $queryDT = $datatable->getQuery();
        $additional = [
            'aggr' => [
                'total_ritasi' => $queryDT->sum('ritasi'),
                'total_produksi' => $queryDT->sum('loaded'),
                'total_distance' => (int) $queryDT->avg('distance')
            ]
        ];

        return $datatable->with($additional)->make(true);
    }

    public function export($type = 'hourly', $document='xlsx')
    {
        if($type=='hourly'){
            return (new ReportHourlyExport)->download('report_'.now()->format('d-M-Y_H-i-s'). '.'.$document);
        }
    }

    public function hourlyDetail(Request $request)
    {
        if(!$request->ajax() && (!$request->has('tag') || !$request->has('date') || !$request->has('hour') || !$request->has('disposal_id'))) {
            abort(404);
        }

        $details = HaulMonitor::where('tag', $request->tag)
            ->where('disposal_id', $request->disposal_id)
            ->where(\DB::raw('HOUR(date_in_disposal)'), $request->hour)
            ->where(\DB::raw('DATE(date_in_disposal)'), $request->date);

        return Datatables::of($details)->addIndexColumn()->make(true);
    }
    
    public function timesheet(Request $request)
    {
        if($request->ajax()){
            return $this->getDatatableTimesheet();
        }

        return view('pages.report.timesheet', [
            'disposals' => Disposal::all(),
            'areas' => Area::all()
        ]);
    }

    public function getDatatableTimesheet()
    {
        return Datatables::of(HaulMonitor::filters(request()->query('filters'))->orderBy('date_in_disposal', 'DESC'))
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

    public function productivityProblem()
    {
    
        return view('pages.report.productivity-problem', [
            'areas' => Area::all(),
            'units' => Unit::all()
        ]);
    }

}
