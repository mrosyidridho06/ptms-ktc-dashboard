<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposal;
use App\Models\Area;
use DataTables;

class AreaController extends Controller
{
    public function __construct(Area $model)
    {
        $this->model = $model;
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(request()->ajax()){
            return $this->getDatatables();
        }
        
        $disposals = Disposal::all();
        $areas = $this->model->paginate();
        
        return view('pages.area.index', compact('disposals', 'areas'));
    }

    public function getDatatables()
    {
        return Datatables::of($this->model->query())->addIndexColumn()->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $disposals = Disposal::all();
        $selected_disposal = $disposals->first();

        if($disposal_id = $request->disposal){
            $selected_disposal = Disposal::find($disposal_id);
        }

        return view('pages.area.create', compact('disposals', 'selected_disposal'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'front_loading' => 'required',
            'distance' => 'required|numeric'
        ]);

        $area = $this->model->create($request->only($this->model->getFillable()));

        return redirect()->back()->withSuccess($area->name.' berhasil ditambahkan');
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $disposals = Disposal::all();
        $selected_disposal = $disposals->first();
        $areas = $this->model->where('id',$id)->first();
        return view('pages.area.edit', compact('areas','disposals','selected_disposal'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Area $area)
    {
        $this->validate($request, [
            'name' => 'required',
            'disposal_id' => 'required',
            'front_loading' => 'required',
            'distance' => 'required|numeric'
        ]);

        $area->fill($request->all())->save();
        return redirect()->back()->withSuccess('Area Berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Area $area)
    {
       $area->delete();
       return redirect()->back()->withSuccess($area->name . ' berhasil dihapus');
    }
}
