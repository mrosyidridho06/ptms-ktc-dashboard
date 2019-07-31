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
        $areas = Area::paginate();
        
        return view('pages.area.index', compact('disposals', 'areas'));
    }

    public function getDatatables()
    {
        return Datatables::of(Area::query())->addIndexColumn()->make(true);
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
        $area = $this->model->create($request->only($this->model->getFillable()));

        return redirect()->back()->withSuccess($area->name.' berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        $areas = Area::where('id',$id)->first();
        return view('pages.area.edit', compact('areas','disposals','selected_disposal'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       Area::where('id',$id)->delete();
       return redirect()->back();
    }
}
