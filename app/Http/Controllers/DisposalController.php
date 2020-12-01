<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposal;
use GuzzleHttp\Client;
use DataTables;


class DisposalController extends Controller
{
    public function __construct(Disposal $model)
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
            return $this->getDatatable();
        }

        $data = ['disposals' => $this->model->paginate()];

        return view('pages.disposal.index', $data);
    }

    public function getDatatable()
    {
        return Datatables::of(Disposal::query())->addIndexColumn()->rawColumns(['status'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.disposal.create');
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
            'name' => 'required|unique:disposals',
            'ip_address' => 'required|unique:disposals',
            'port' => 'required'
        ]);

        $disposal = Disposal::create($request->only($this->model->getFillable()));
        
        return redirect()->route('disposal.show', $disposal->id)->withSuccess('Disposal berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Disposal $disposal)
    {
        return view('pages.disposal.show', compact('disposal'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Disposal $disposal)
    {
        return view('pages.disposal.edit', compact('disposal'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Disposal $disposal)
    {
        $disposal->update($request->all());
        $disposal->sync();

        $response = redirect()->back()->withSuccess($disposal->name.' berhasil diperbarui');

        if(!$disposal->sync_status){
            return $response->withError($disposal->sync_message);
        }

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Disposal $disposal)
    {
        if(\App\Models\HaulMonitor::where('disposal_id', $disposal->id)->exists()){
            return redirect()->back()->withError('Tidak bisa dihapus, data telah jadi rujukan data lain');
        }

        $disposal->deleteSync();
        return redirect()->back();
    }

    public function sync(Disposal $disposal)
    {
        $sync = $disposal->sync();

        $redirect = redirect()->back();
        if($sync){
            return $redirect->withSuccess('Berhasil terhubung ke disposal');
        }
        
        return $redirect->withError('Gagal menghubungkan ke disposal');
    }
}
