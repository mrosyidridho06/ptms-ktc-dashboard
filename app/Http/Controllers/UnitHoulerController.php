<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UnitHoulerRequest;
use App\Models\UnitHouler;
use App\Models\UnitHoulerTag;
use DataTables;

class UnitHoulerController extends Controller
{
    public function index()
    {
        if(request()->ajax()){
            return Datatables::of(UnitHouler::with('model'))->addIndexColumn()->make(true);
        }

        return view('pages.unit-houler');
    }

    public function store(UnitHoulerRequest $request)
    {
        if($request->ajax()){
            $houler = new UnitHouler;
            $houler->createSync($request->all());
    
            return response()->json([
                'data' => $houler,
                'message' => $houler->id .' berhasil ditambahkan'
            ]);
        }

        \Excel::import(new \App\Imports\UnitHoulerImport, $request->file('file'));
        return redirect()->back()->withSuccess('Data berhasil diimport');
    }

    public function update(Request $request, UnitHouler $houler)
    {
        $houler->updateSync($request->all());

        return response()->json([
            'data' => $houler,
            'message' => $houler->id . ' berhasil diperbarui'
        ]);
    }

    public function destroy(UnitHouler $houler)
    {
        if(\App\Models\HaulMonitor::where('houler_id', $houler->id)->exists()){
            return response()->json([
                'message' => 'Tidak bisa dihapus, data sudah terekord ke database'
            ], 500);
        }

        $houler->deleteSync();
        return response()->json([
            'data' => $houler,
            'message' => $houler->id . ' berhasil dihapus'
        ]);
    }

    public function indexAPI(Request $request)
    {
        $houlers = new UnitHouler;

        if($request->has('except')){
            $houlers = $houlers->where('id', '!=', $request->except);
        }

        if($houler_id=$request->query('id')){
            $houlers = $houlers->where('id', 'like', '%'.$houler_id);
        }
        
        if($request->has('tags')){
            if($request->tags == 'false'){
                $houlers = $houlers->doesnthave('tags');
            }elseif($request->tags == 'true'){
                $houlers = $houlers->has('tags');
            }
        }
        
        $data = $houlers->paginate();
        // $data['pagination'] = 12;
        return $data;
    }
    
    public function indexTags(UnitHouler $houler)
    {
        return $houler->tags()->orderBy('sequence')->get();
    }

    public function storeTags(Request $request, UnitHouler $houler)
    {
        if(!count(array_filter($request->tags))){
            return response()->json([
                'message' => 'Silahkan isi salah satu tag'
            ], 422);
        }

        $checktag = $this->checkTag($request->tags, $houler);
        if(!$checktag){
            return response()->json([
                'message' => 'Tag sudah digunakan'
            ], 422);
        }
        $houler->saveTags($request->tags, $request->target_move_id);
        $message = ' berhasil disimpan';
        if($request->target_move_id){
            $message = ' berhasil dipindahkan ke ' . $request->target_move_id;
        }
        
        return response()->json([
            'data' => $houler,
            'message' => 'Tags untuk ' . $houler->id . $message
        ]);
    }

    public function hasMonitors(Request $request)
    {
        return UnitHouler::whereHas('monitors')->get();
    }

    public function checkTag($tag, $houler)
    {
        $check = true;
        if(is_array($tag)){
            foreach(array_filter($tag) as $t){
                $check_tag = UnitHoulerTag::where('tag', $t)->first();
                if($check_tag){
                    if($check_tag->houler_id !== $houler->id){
                        $check = false;
                        break;
                    }
                }
            }
        }else{
            $check_tag = UnitHoulerTag::where('tag', $tag)->count();
            if($check_tag){
                $check = false;   
            }

        }
        return $check;
    }
}
