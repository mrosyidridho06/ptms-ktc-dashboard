<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UnitLoader;
use DataTables;

class UnitLoaderController extends Controller
{
    public function index()
    {
        if(request()->ajax()){
            return Datatables::of(UnitLoader::with('model'))->addIndexColumn()->make(true);   
        }
        return view('pages.unit-loader');
    }

    public function store(Request $request)
    {
        if($request->ajax()){
            $loader = new UnitLoader;
            $loader->createSync($request->all());
    
            return response()->json([
                'data' => $loader,
                'message' => $loader->id_exc.' Berhasil ditambahkan'
            ], 201);
        }

        \Excel::import(new \App\Imports\UnitLoaderImport, $request->file('file'));
        return redirect()->back()->withSuccess('Data berhasil diimport');
    }

    public function update(Request $request, UnitLoader $loader)
    {
        $loader->updateSync($request->all());

        return response()->json([
            'data' => $loader,
            'message' => $loader->id_exc . ' Berhasil diperbarui'
        ]);
    }

    public function destroy(UnitLoader $loader)
    {
        $loader->deleteSync();

        return response()->json([
            'data' => $loader,
            'message' => $loader->id_exc . ' Berhasil dihapus'
        ]);
    }

    public function indexAPI(Request $request)
    {
        $loader = new UnitLoader;
        if($id = $request->query('id_exc')){
            $loader = $loader->where('id_exc', 'like', '%'.$id.'%');
        }
        return $loader->paginate();
    }
}
