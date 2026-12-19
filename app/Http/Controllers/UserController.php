<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Permission;
use App\Models\PermissionUser;

class UserController extends Controller
{
    public function list(Request $request)
{
    // Ambil parameter pencarian dari query string
    $search = $request->get('search');

    if ($search) {
        $getRecord = User::where('nama', 'like', "%$search%")
                         ->orWhere('email', 'like', "%$search%")
                         ->paginate(5); // Gunakan paginate untuk pencarian
    } else {
        $getRecord = User::where('nama', '!=', 'Admin')->paginate(5); // Tetap gunakan paginate kalau tidak ada pencarian
    }
    

    $data['getRecord'] = $getRecord;
    return view('panel.user.list', $data);
}


    public function add() 
    {
        $getPermission = Permission::getRecord();
        $data['getPermission'] = $getPermission;

        return view('panel.user.add', $data);
    }

    public function insert(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
        ],[
            'nama.required' => "Nama harus diisi!",
            'email.required' => 'Email harus diisi!',
            'email.email' => 'Format Email Salah!',
            'email.unique' => 'Email sudah terdaftar!',
            'password.required' => 'Password harus diisi!'
        ]);

        $user = new User;
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'pegawai';
        $user->save();

        PermissionUser::InsertUpdateRecord($request->permission_id, $user->id);

        return redirect('panel/user')->with('success', "Akun berhasil dibuat!");
    }

    public function edit($id)
    {
        $data['getRecord'] = User::getSingle($id);
        $data['getPermission'] = Permission::getRecord();
        $data['getUserPermission'] = PermissionUser::getUserPermission($id);


        return view('panel.user.edit', $data);
    }

    public function update($id, Request $request)
    {
        $user = User::getSingle($id);
        $user->nama = $request->nama;
        $user->email = $request->email;
        if(!empty($request->password))
        {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        PermissionUser::InsertUpdateRecord($request->permission_id, $user->id);

        return redirect('panel/user')->with('success', "Data akun berhasil diupdate!");
    }

    public function delete($id)
    {
        $user = User::findOrFail($id); // Temukan user berdasarkan ID
        $user->delete(); // Hapus user
    }
}
