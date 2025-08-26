<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\admin;
use App\Models\siswa;
use App\Models\guru;
use Illuminate\Support\Facades\Hash;
use Exception;

class adminController extends Controller
{
    //
    public function formLogin()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {

        $admin = admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            // simpan ke session
            session(['admin_id' => $admin->id, 'admin_username' => $admin->username, 'admin_role' => $admin->role]);
            return redirect()->route('home');
        }
        return back()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        //hapus session
        session()->forget(['admin_id', 'admin_username']);
        return redirect()->route('landing');
    }

    public function formRegister()
    {
        return view('register');
    }

    public function prosesRegister(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string|max:50|unique:dataadmin,username',
                'password' => 'required|string|min:8',
                'role' => 'required|string|in:admin,guru,siswa',
            ]);

            // Create admin account
            $admin = admin::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            // Create related records based on role
            if ($request->role === 'guru') {
                guru::create([
                    'id' => $admin->id,
                    'nama' => $request->nama_guru,
                    'mapel' => $request->mapel
                ]);
            } elseif ($request->role === 'siswa') {
                siswa::create([
                    'id' => $admin->id,
                    'nama' => $request->nama_siswa,
                    'tb' => $request->tb,
                    'bb' => $request->bb
                ]);
            }

            return redirect()->route('login')->with('success', 'Registrasi berhasil!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Registrasi gagal: ' . $e->getMessage());
        }
    }
}
