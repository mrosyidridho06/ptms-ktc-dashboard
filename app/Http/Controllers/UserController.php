<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\User;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        return view('pages.user', [
            'roles' => Role::all()
        ]);
    }

    public function dtTable()
    {
        return Datatables::of(User::query())
                ->addIndexColumn()
                ->addColumn('role', function($user){
                    return $user->roles()->first()->name;
                })
                ->addColumn('action', function($user){
                    $disabled = $user->is_default ? ' disabled' : '';
                    return "
                        <button class=\"btn_edit btn btn-primary btn-sm\" data-toggle=\"modal\" data-target=\"#modal__edit\"><i class=\"fa fa-pencil\"></i> Edit</button>
                        <button class=\"btn_delete btn btn-danger btn-sm\" data-toggle=\"modal\" data-target=\"#modal__delete\" $disabled><i class=\"fa fa-trash\"></i> Hapus</button>
                    ";
                })
                ->rawColumns(['action', 'role'])
                ->make(true);
    }

    public function store(Request $request)
    {
        \Validator::extend('valid_username', function($attr, $value){
            return preg_match('/^\S*$/u', $value);
        });
        $validate = \Validator::make($request->all(), [
            'name' => 'required',
            'username' => 'required|valid_username|unique:users,username',
            'email' => 'required|email',
            'password' => 'required',
            'c_password' => 'same:password',
            'role' => 'required'
        ], ['valid_username' => 'please enter valid username.']);
        
        if($validate->fails()){
            return response()->json($validate->errors(), 422);
        }

        $user = new User;
        $user->fill($request->all());
        $user->save();

        $user->assignRole($request->role);

        return response()->json([
            'message' => $user->name . ' berhasil ditambahkan' 
        ]);
    }
    
    public function update(Request $request, User $user)
    {
        $validate = \Validator::make($request->all(), [
            'name' => 'required',
            'username' => 'required|unique:users,username,'.$user->id,
            'email' => 'required|unique:users,email,'.$user->id
        ]);
        
        if($validate->fails()){
            return response()->json($validate->errors(), 422);
        }
        
        $user->fill($request->all());
        $user->save();

        return response()->json([
            'message' => 'User berhasil disimpan'
        ]);
    }

    public function delete(User $user)
    {
        $user->delete();
        return response()->json([
            'message' => $user->name.' Berhasil dihapus'
        ]);
    }
}
