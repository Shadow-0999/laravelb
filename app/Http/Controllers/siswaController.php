<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\siswa;
use App\Models\guru;
use App\Models\admin;
use Illuminate\Support\Facades\Hash;

class siswaController extends Controller
{
    // ================= HOME =================
    public function home()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('login');
        }

        $role = session('admin_role');
        $id   = session('admin_id');

        $daftarSiswa = siswa::all();

        switch ($role) {
            case 'admin':
                return view('home', compact('daftarSiswa'));

            case 'guru':
                $guru = guru::where('id', $id)->first();
                return view('home', compact('guru', 'daftarSiswa'));

            case 'siswa':
                $siswa = siswa::where('id', $id)->first();
                return view('home', compact('siswa', 'daftarSiswa'));

            default:
                return redirect()->route('login');
        }
    }

    // ================= CREATE =================
    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|unique:dataadmin,username',
            'password' => 'required|min:4',
            'nama'     => 'required|string',
            'tb'       => 'required|numeric',
            'bb'       => 'required|numeric',
        ]);

        // 1. Buat akun login siswa di dataadmin
        $admin = admin::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
        ]);

        // 2. Buat biodata siswa di datasiswa
        siswa::create([
            'id'   => $admin->id,  // FK ke dataadmin
            'nama' => $request->nama,
            'tb'   => $request->tb,
            'bb'   => $request->bb,
        ]);

        return redirect()->route('home')->with('success', 'Siswa berhasil ditambahkan!');
    }

    // ================= EDIT / UPDATE =================
    public function edit($idsiswa)
{
    $siswa = siswa::findOrFail($idsiswa);
    return view('siswa.edit', compact('siswa'));
}

public function update(Request $request, $idsiswa)
{
    $siswa = siswa::findOrFail($idsiswa);
    $siswa->update($request->only('nama', 'tb', 'bb'));
    return redirect()->route('home')->with('success', 'Siswa berhasil diperbarui!');
}


    // ================= DELETE =================
    public function destroy($id)
    {
        $siswa = siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('home')->with('success', 'Siswa berhasil dihapus!');
    }
}
