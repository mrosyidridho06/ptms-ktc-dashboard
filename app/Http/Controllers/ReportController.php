<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\Views\ReportHourly;
use App\Models\Disposal;
use App\Models\HaulMonitor;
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
use App\Models\Views\Hourmeter;
use App\Exports\ReportHourmeterExport;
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
        $query = ReportHourly::filters(request()->filters)->orderBy('date_in_disposal')->orderBy('time');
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

        // dd(request()->query('filters'));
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

        // if()

        $persons = $model->get();

        return view('pages.report.summary', compact('persons'));
    }

    public function summaryExport()
    {
        return (new SummaryExport)->download('summary_'.now()->format('d-M-Y_H-i-s'). '.xlsx');        
    }

    public function hourmeter(Request $request)
    {
        $query = Hourmeter::filters($request);
                    
        if(request()->ajax()){
            // $checkUserRole = auth()->user()->hasRole('ccr');
            return Datatables::of($query)
                             ->addIndexColumn()
                            //  ->addColumn('action', function($model)use($checkUserRole){
                            //      $problemID = $model->id;
                            //      $btn = "";
                            //      if($checkUserRole){
                            //          if(is_editable($model)){
                            //              $btn .= "<button class=\"btn_edit btn btn-primary btn-sm\" data-toggle=\"modal\" data-target=\"#modal__edit\"><i class=\"fa fa-pencil\"></i> Edit</button>
                            //              <button class=\"btn_delete btn btn-danger btn-sm\" data-toggle=\"modal\" data-target=\"#modal__delete\"><i class=\"fa fa-trash\"></i> Hapus</button>";
                            //          }
                            //      }
                            //      return $btn;
                            //  })
                            //  ->rawColumns(['action'])
                             ->make(true);
        }
        
        if(request()->query('export')){
            return (new ReportHourmeterExport)->download('hourmeter_'.now()->format('d-M-Y_H-i-s'). '.xlsx');
        }
        
        return view('pages.report.hourmeter');
        // , [
        //     'problems' => Problem::all()
        // ]
    }
}
