<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Person;

class PersonController extends Controller
{
    public function index(Request $request)
    {
        $person = Person::where('position', $request->position);
        if($name = $request->query('name')){
            $person = $person->where('name', 'like', '%'.$name.'%');
        }
        return $person->paginate();
    }
}
