<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UnitModel;

class UnitModelController extends Controller
{
    public function indexAPI(Request $request)
    {
        $model = new UnitModel;
        if($request->has('category')){
            $model = $model->where('category', $request->category);
        }
        
        if($request->has('name')){
            $model = $model->where('name', 'like', '%'.$request->name.'%');
        }

        return $model->paginate();
    }
}
