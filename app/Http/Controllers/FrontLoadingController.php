<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposal;
use App\Models\FrontLoading;
use DataTables;

class FrontLoadingController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()){
            return Datatables::of(FrontLoading::where('disposal_id', $request->disposal_id))->addIndexColumn()->make(true);
        }

        return view('pages.front-loading', [
            'disposals' => Disposal::all()
        ]);
    }

    public function store(Request $request)
    {
        $condBlok = ['pit' => $request->pit, 'blok' => $request->blok, 'distance' => $request->distance, 'disposal_id' => $request->disposal_id];
        $check = FrontLoading::where($condBlok)->count();

        if($check){
            return response()->json([
                'message' => 'Front Loading Pit' . $request->pit . ' Jarak ' . $request->distance . ' sudah ada'
            ], 422);
        }

        $frontLoading = new FrontLoading;
        $frontLoading->createSync($request->all());

        return response()->json([
            'data' => $frontLoading,
            'message' => 'PIT ' . $frontLoading->pit . ' Blok ' . $frontLoading->blok . ' disposal ' . $frontLoading->disposal->name . ' berhasil ditambahkan'
        ]);
    }

    public function update(Request $request, FrontLoading $frontLoading)
    {
        $frontLoading->updateSync($request->all());

        return response()->json([
            'data' => $frontLoading,
            'message' => 'Berhasil diperbarui'
        ]);
    }

    public function destroy(FrontLoading $frontLoading)
    {
        if(\App\Models\SetupUnit::where('front_loading_id', $frontLoading->id)->exists()){
            return response()->json([
                'message' => 'Tidak bisa dihapus, data sudah terekord ke database'
            ], 500);
        }
        
        $frontLoading->deleteSync();

        return response()->json([
            'data' => $frontLoading,
            'message' => 'Berhasil dihapus'
        ]);
    }

    public function indexAPI(Request $request)
    {
        $frontLoading = FrontLoading::query();

        if($disposal_id = $request->disposal_id){
            $frontLoading = $frontLoading->where('disposal_id', $disposal_id);
        }
        // if($name = $request->query('name')){
        //     $frontLoading = $frontLoading->where('name', 'like', '%'.$name.'%');
        // }
        return $frontLoading->paginate();
    }
}
