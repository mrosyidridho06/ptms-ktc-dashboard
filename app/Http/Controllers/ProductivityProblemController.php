<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductivityProblem;
use App\Models\ProductivityProblemHouler;
use App\Models\UnitHouler;
use Illuminate\Support\Facades\Validator;
use Yajra\Datatables\Datatables;
use App\Models\Problem;
use App\Exports\ProductivityProblemExport;
use DB;

class ProductivityProblemController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductivityProblem::getQueryDatatable();
                    
        if(request()->ajax()){
            $checkUserRole = auth()->user()->hasRole('ccr');
            return Datatables::of($query)
                             ->addIndexColumn()
                             ->addColumn('action', function($model)use($checkUserRole){
                                 $problemID = $model->id;
                                 $btn = "";
                                 if($checkUserRole){
                                     if(is_editable($model)){
                                         $btn .= "<button class=\"btn_edit btn btn-primary btn-sm\" data-toggle=\"modal\" data-target=\"#modal__edit\"><i class=\"fa fa-pencil\"></i> Edit</button>
                                         <button class=\"btn_delete btn btn-danger btn-sm\" data-toggle=\"modal\" data-target=\"#modal__delete\"><i class=\"fa fa-trash\"></i> Hapus</button>";
                                     }
                                 }
                                 return $btn;
                             })
                             ->rawColumns(['action'])
                             ->make(true);
        }
        
        if(request()->query('export')){
            return (new ProductivityProblemExport)->download('productivity_problem_'.now()->format('d-M-Y_H-i-s'). '.xlsx');
        }
        
        return view('pages.report.productivity-problem', [
            'problems' => Problem::all()
        ]);
    }

    public function store(Request $request)
    {
        $validator = $this->validateRequest($request);

        if($validator->fails()){
            return response()->json([
                'message' => $validator->messages()
            ], 422);
        }

        $problem = ProductivityProblem::create($request->all());
        
        return response()->json([
            'data' => $problem,
            'message' => 'Berhasil ditambahkan'
        ], 200);
    }

    public function validateRequest($request)
    {
        $rules = [
            'hour_awal' => 'required|date_format:H:i:s',
            'hour_akhir' => 'required|date_format:H:i:S',
            'problem_id' => 'required'
        ];

        $messages = [
            'hour_awal.required' => 'Jam Awal wajib diisi',
            'hour_akhir.required' => 'Jam Akhir wajib diisi',
            'hour_awal.date_format' => 'Format Jam Awal Tidak Sesuai',
            'hour_akhir.date_format' => 'Format Jam Akhir Tidak Sesuai',
            'houler_id.required' => 'Unit Houler wajib diisi',
            'problem.required' => 'Problem wajib diisi'
        ];

        return Validator::make($request->all(), $rules, $messages);
    }
    
    public function update(Request $request, ProductivityProblem $problem)
    {
        $validator = $this->validateRequest($request);

        if($validator->fails()){
            return response()->json([
                'message' => $validator->messages()
            ], 422);
        }


        $problem->updateProblem($request);
        return response()->json([
            'data' => $problem,
            'message' => 'Berhasil disimpan'
        ], 200);
    }

    public function delete(ProductivityProblem $problem)
    {
        $problem->delete();

        return response()->json([
            'data' => $problem,
            'message' => 'Berhasil dihapus'
        ]);
    }

    public function detail($problem)
    {
        return response()->json(ProductivityProblem::with('houlers')->find($problem));
    }
}
