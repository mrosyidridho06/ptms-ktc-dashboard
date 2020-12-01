<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\Person;

class ForemanController extends Controller
{
    public function index()
    {
        if(request()->ajax()){
            return Datatables::of(Person::position('foreman'))->addIndexColumn()->make(true);
        }

        return view('pages.foreman');
    }

    public function store(Request $request)
    {
        if(!$request->ajax()){
            abort(404);
        }

        $foreman = new Person('foreman');
        $foreman->createSync($request->all());

        return response()->json([
            'data' => $foreman,
            'message' => 'Berhasil ditambahkan'
        ]);
    }

    public function update(Request $request, Person $foreman)
    {
        $foreman->fill($request->all());
        $foreman->save();

        return response()->json([
            'data' => $foreman,
            'message' => 'Berhasil diperbarui'
        ]);
    }

    public function destroy(Person $foreman)
    {
        if(\App\Models\HaulMonitor::where('foreman_id', $foreman->id)->exists()){
            return response()->json([
                'message' => 'Tidak bisa dihapus, data sudah terekord ke database'
            ], 500);
        }
        $foreman->delete();
        return response()->json([
            'data' => $foreman,
            'message' => 'Berhasil dihapus'
        ]);
    }
}
