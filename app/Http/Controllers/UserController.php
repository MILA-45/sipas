<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facedes\Hash;

class UserController extends Controller
{
    public function index(){
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create(){
        return view('admin.users.create');
    }

    public function store(Request $request){

        $request->validate([
        'username'  => 'required|unique:users',
        'name'      => 'required',
        'nis'       => 'required',
        'kelas'     => 'required',
        'password'  => 'required|confirmed|min:6',
        ]);

        User::create([
        'username'  => $request->username,
        'name'      => $request->name,
        'nis'       => $request->nis,
        'kelas'     => $request->kelas,
        'password'  => bcrypt($request->password),
        'role'      => 'user',
        ]);

        return redirect()->route('admin.users.index')
        ->with('success', 'Akun berhasil dibuat');
    }

    public function edit(User $user){
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user){
        $request->validate([
        'username'      => 'required',
        'name'          => 'required|unique:users,name'. $user->id,
        'nis'           => 'required',
        'kelas'         => 'required',
        'password'      => 'nullable|confirmed|min:6',
        ]);

        $data = $request-> only([
            'username', 'name', 'nis', 'kelas'
        ]);

        if ($request->filled('password')){
            $data['password'] = Hash::make($request->password);
        }

        $user->update($date);
        return redirect()->route('admin.users.index')
        ->with('success', 'Akun berhasil diupdate');
    }

    public function destroy($id){
        User::findOrFail($id)->delete();

        return redirect()->route('admin.users.index')
        ->with('success', 'Akun berhasil dihapus');
    }
}
