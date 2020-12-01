<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SetupUnit;

class SetupUnitController extends Controller
{
    public function index(Request $request)
    {
        $model = SetupUnit::with('houler');
        if($setup_id = $request->query('setup_id')){
            $model = $model->where('setup_id', $setup_id);
        }

        if($houler_id = $request->query('houler_id')){
            $model = $model->where('houler_id', 'like', '%'.$houler_id.'%');
        }

        return $model->paginate();
    }
}
