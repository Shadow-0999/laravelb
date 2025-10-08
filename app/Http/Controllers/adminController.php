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
    // ================= FORM LOGIN =================
    public function formLogin()
    {
        return view('login');
    }

    // ================= PROSES LOGIN =================
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            // simpan ke session
            session([
                'admin_id' => $admin->id,
                'admin_username' => $admin->username,
                'admin_role' => $admin->role,
            ]);

            return redirect()->route('home');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    // ================= LOGOUT =================
    public function logout()
    {
        session()->flush(); // hapus semua session
        return redirect()->route('landing');
    }

    // ================= FORM REGISTER =================
    public function formRegister()
    {
        return view('register');
    }

    // ================= PROSES REGISTER =================
    public function prosesRegister(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string|max:50|unique:dataadmin,username',
                'password' => 'required|string|min:4', // dibuat 4 biar mudah testing
                'role' => 'required|string|in:admin,guru,siswa',
            ]);

            // Simpan data ke tabel dataadmin
            $admin = admin::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            // Jika role guru, buat data di tabel dataguru
            if ($request->role === 'guru') {
                guru::create([
                    'id' => $admin->id,
                    'nama' => $request->nama_guru,
                    'mapel' => $request->mapel,
                ]);
            }

            // Jika role siswa, buat data di tabel datasiswa
            elseif ($request->role === 'siswa') {
                siswa::create([
                    'id' => $admin->id,
                    'nama' => $request->nama_siswa,
                    'tb' => $request->tb,
                    'bb' => $request->bb,
                ]);
            }

            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Registrasi gagal: ' . $e->getMessage());
        }
    }
}
