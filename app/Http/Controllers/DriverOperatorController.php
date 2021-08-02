<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\Person;

class DriverOperatorController extends Controller
{
    public function index()
    {
        if(request()->ajax()){
            return Datatables::of(Person::position('driver|operator'))->addIndexColumn()->make(true);
        }

        return view('pages.driver-operator');
    }

    public function store(Request $request)
    {
        if(!$request->ajax()){
            // abort(404);
            \Excel::import(new \App\Imports\PersonImport, $request->file('file'));
            return redirect()->back()->withSuccess('Data berhasil diimport');
        }

        if(Person::where('employee_id', $request->employee_id)->exists()){
            return response()->json([
                'message' => 'Tidak bisa ditambahkan, ID Pekerja sudah terekord ke database'
            ], 500);
        }

        $supervisor = new Person('driver');
        $supervisor->createSync($request->all());

        return response()->json([
            'data' => $supervisor,
            'message' => 'Berhasil ditambahkan'
        ]);
    }

    public function update(Request $request, Person $driverOperator)
    {
        if(Person::where('id', '!=', $driverOperator->id)->where('employee_id', $request->employee_id)->exists()){
            return response()->json([
                'message' => ' Tidak bisa ditambahkan, ID Pekerja sudah terekord ke database'
            ], 500);
        }
        $driverOperator->fill($request->all());
        $driverOperator->save();

        return response()->json([
            'data' => $driverOperator,
            'message' => 'Berhasil diperbarui'
        ]);
    }

    public function destroy(Person $driverOperator)
    {
        if(\App\Models\HaulMonitor::where('driver_id', $driverOperator->id)->orWhere('operator_id', $driverOperator->id)->exists()){
            return response()->json([
                'message' => 'Tidak bisa dihapus, data sudah terekord ke database'
            ], 500);
        }

        $driverOperator->delete();
        return response()->json([
            'data' => $driverOperator,
            'message' => 'Berhasil dihapus'
        ]);
    }
}
