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

        return view('pages.driver-operator.index');
    }

    public function store(Request $request)
    {
        if(!$request->ajax()){
            abort(404);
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
        $driverOperator->fill($request->all());
        $driverOperator->save();

        return response()->json([
            'data' => $driverOperator,
            'message' => 'Berhasil diperbarui'
        ]);
    }

    public function destroy(Person $driverOperator)
    {
        $driverOperator->delete();
        return response()->json([
            'data' => $driverOperator,
            'message' => 'Berhasil dihapus'
        ]);
    }
}
