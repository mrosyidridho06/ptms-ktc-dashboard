<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Disposal;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function dashboard()
    {
        $selected_disposal = Disposal::first();
        $disposals = Disposal::all();
        return view('dashboard', compact('selected_disposal', 'disposals'));
    }
}
