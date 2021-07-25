<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Person;
use Yajra\Datatables\Datatables;

class SupervisorController extends Controller
{
    public function index()
    {
        if(request()->ajax()){
            return Datatables::of(Person::position('supervisor'))->addIndexColumn()->make(true);
        }

        return view('pages.supervisor');
    }

    public function store(Request $request)
    {
        if(!$request->ajax()){
            // abort(404);, 'local', \Maatwebsite\Excel\Excel::XLSX
            // \Excel::import(new \App\Imports\PersonAdjustmentImport, $request->file('file')->getRealPath());
            // $path = $request->file('file')->store('temp');
            // \Excel::import(new \App\Imports\PersonAdjustmentImport, storage_path('app').'/'.$path);
            // return (new \App\Imports\PersonAdjustmentImport)->toCollection($request->file('file'));
            // \Excel::import(new \App\Imports\PersonAdjustmentImport, $request->file('file'));
            \Excel::import(new \App\Imports\PersonImport, $request->file('file'));
            return redirect()->back()->withSuccess('Data berhasil diimport');
        }

        if(Person::where('employee_id', $request->employee_id)->exists()){
            return response()->json([
                'message' => 'Tidak bisa ditambahkan, ID Pekerja sudah terekord ke database'
            ], 500);
        }

        $supervisor = new Person('supervisor');
        $supervisor->createSync($request->all());

        return response()->json([
            'data' => $supervisor,
            'message' => 'Berhasil ditambahkan'
        ], 201);
    }

    public function update(Request $request, Person $supervisor)
    {
        if(Person::where('id', '!=', $supervisor->id)->where('employee_id', $request->employee_id)->exists()){
            return response()->json([
                'message' => ' Tidak bisa ditambahkan, ID Pekerja sudah terekord ke database'
            ], 500);
        }
        $supervisor->fill($request->all());
        $supervisor->save();

        return response()->json([
            'data' => $supervisor,
            'message' => 'Berhasil diperbarui'
        ]);
    }

    public function destroy(Person $supervisor)
    {
        if(\App\Models\HaulMonitor::where('supervisor_id', $supervisor->id)->exists()){
            return response()->json([
                'message' => 'Tidak bisa dihapus, data sudah terekord ke database'
            ], 500);
        }

        $supervisor->delete();
        return response()->json([
            'data' => $supervisor,
            'message' => 'Berhasil dihapus'
        ]);
    }
}
