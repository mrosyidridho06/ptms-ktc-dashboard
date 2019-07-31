<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DataTables;
use App\Models\Unit;
use App\Models\Area;
use GuzzleHttp\Client;

class UnitController extends Controller
{
    public function __construct(Unit $model)
    {
        $this->model = $model;
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()){
            return $this->getDatatable();
        }

        $units = Unit::paginate();
        return view('pages.unit.index', compact('units'));
    }

    public function getDatatable()
    {
        if(!request()->ajax()){
            abort(404);
        }
        
        return Datatables::of(Unit::query())
                         ->addIndexColumn()
                         ->addColumn('driver_name', function ($unit) {
                            return $unit->driver->name ?? '';
                        })
                         ->make(true);
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $areas = Area::all();
        $selected_area = $areas->first();
        if($get_area = $request->query('area')){
            $selected_area = Area::find($get_area);
        }

        return view('pages.unit.create', [
            'areas' => $areas,
            'selected_area' => $selected_area,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->model->createSync($request->all());
        return redirect()->back()->withSuccess('Unit berhasil ditambahkan');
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
    public function edit(Unit $unit, Request $request)
    {
        $areas = Area::all();
        $selected_area = $areas->first();
        if($get_area = $request->query('area')){
            $selected_area = Area::find($get_area);
        }

        return view('pages.unit.edit', [
            'areas' => $areas,
            'selected_area' => $selected_area,
            'unit' => $unit
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Unit $unit)
    {
        $unit->updateSync($request->only($this->model->getFillable()));
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Unit $unit)
    {
        $unit->deleteSync();
        return redirect()->back();
    }
}
