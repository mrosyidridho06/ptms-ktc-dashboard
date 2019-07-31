<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\Views\ReportHourly;
use App\Models\Disposal;
use App\Models\HaulMonitor;
use App\Models\Area;

class ReportController extends Controller
{
    public function hourly(Request $request)
    {
        if($request->ajax()){
            return $this->getDatatableHourly();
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
                'total_distance' => $queryDT->sum('distance')
            ]
        ];

        return $datatable->with($additional)->make(true);
    }


    public function hourlyDetail(Request $request, int $report)
    {
        // if(!$request->ajax()) abort(404);
        // dd(ReportHourly::orderBy('date_in_disposal'));
        $report = ReportHourly::where('row_number', $report)->first();
        // dd(ReportHourly::where('row_number', intval($report))->first());
        // dd($report);
        // $report = \DB::connection('mysql_views')->table('report_hourly')->select('*')->where('row_number', $report)->get();
        return Datatables::of($report->details())->addIndexColumn()->make(true);
    }
    
    public function timesheet(Request $request)
    {
        if($request->ajax()){
            return $this->getDatatableTimesheet();
        }

        return view('pages.report.timesheet');
    }

    public function getDatatableTimesheet()
    {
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
}
