<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        return view('pages.profile', [
            'user' => auth()->user()
        ]);
    }

    public function save(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'email|required',
            'username' => 'required',
            'password' => 'nullable',
            'c_password' => 'required_with:password|same:password'
        ]);

        $user = auth()->user();
        $user->fill([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username
        ]);

        if(!empty($request->password)){
            $user->password = $request->password;
        }

        if($request->hasFile('photo')){
            $imageName = 'profile_'.$user->username.'.'.$request->photo->getClientOriginalExtension();
            $request->photo->storeAs('images/profile/', $imageName, 'public');
            $user->image = $imageName;
        }
        
        $user->save();

        return redirect()->back()->withSuccess('Berhasil disimpan');
    }
}
