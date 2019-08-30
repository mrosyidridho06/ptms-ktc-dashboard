<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;

class ShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.jam-kerja.index', [
            'shifts' => Shift::all()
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
        $fails = false;

        //validasi
        foreach($request->all() as $id => $value){
            $fails = empty($value[0]) || empty($value[1]);
            if($fails) {
                return redirect()->back()->withError('Kolom inputan wajib diisi!');
                break;
            }
        }


        foreach ($request->all() as $id => $value) {
            if($id == '_token') continue;
            $attr = ['start' => $value[0],'end' => $value[1]];
            $shift = Shift::find($id)->fill($attr);
            $shift->save();
        }

        return redirect()->back()->withSuccess('Berhasil disimpan');
    }
}
