<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UnitLoader;

class UnitBrandController extends Controller
{
    public function indexAPI(Request $request)
    {
        $model = new UnitLoader;
        if($request->has('name')){
            $model = $model->where('brand', 'like', '%'.$request->name.'%');
        }
        $model = $model->get()->unique('brand');
        return $model;
    }
}
