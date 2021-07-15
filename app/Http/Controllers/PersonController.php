<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Person;

class PersonController extends Controller
{
    public function index(Request $request)
    {
        $person = Person::query();
        // where('position', $request->position);
        if($position = $request->position){
            $person = $person->where('position', $position);
        }
        if($name = $request->query('name')){
            $person = $person->where('name', 'like', '%'.$name.'%');
        }
        return $person->paginate();
    }
}
