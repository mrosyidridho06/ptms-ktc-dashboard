<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductivityProblem;
use App\Models\UnitHouler;
use Illuminate\Support\Facades\Validator;
use Yajra\Datatables\Datatables;
use App\Models\Problem;

class ProductivityProblemController extends Controller
{
    public function index()
    {
        if(request()->ajax()){
            return Datatables::of(ProductivityProblem::filters(request())->latest()->with(['problem']))
                            ->addIndexColumn()
                            ->addColumn('action', function($model){
                                $disabled = $model->setupunits()->exists() ? 'disabled' : '';

                                return "
                                    <button class=\"btn_edit btn btn-primary btn-sm\" data-toggle=\"modal\" data-target=\"#modal__edit\"><i class=\"fa fa-pencil\"></i></button>
                                    <button class=\"btn_delete btn btn-danger btn-sm\" data-toggle=\"modal\" data-target=\"#modal__delete\" $disabled><i class=\"fa fa-trash\"></i></button>
                                ";
                            })
                            ->rawColumns(['action'])
                            ->make(true);
        }
        
        return view('pages.report.productivity-problem', [
            'areas' => [],
            'houlers' => UnitHouler::all(),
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
            'hour_awal' => 'required',
            'hour_akhir' => 'required',
            'houler_id' => 'required',
            'problem_id' => 'required'
        ];

        $messages = [
            'hour_awal.required' => 'Jam Awal wajib diisi',
            'hour_akhir.required' => 'Jam Akhir wajib diisi',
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


        $problem->fill($request->all())->save();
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
}
