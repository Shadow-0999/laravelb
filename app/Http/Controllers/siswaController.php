<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\siswa;
use App\Models\guru;
use App\Models\admin;
use App\Models\kbm;
use App\Models\walas; // tambahkan jika kamu punya model walas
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

        switch ($role) {
            case 'admin':
                // Admin melihat semua siswa dan semua jadwal KBM
                $daftarSiswa = siswa::all();
                $daftarKbm   = kbm::with(['guru', 'walas'])->get();
                return view('home', compact('daftarSiswa', 'daftarKbm'));

            case 'guru':
                // Guru dilihat berdasarkan kolom 'id' (FK ke dataadmin)
                $guru = guru::with([
                    'kbm.walas',             // jadwal mengajar
                    'walas.kelas.siswa',     // jika guru ini juga wali kelas
                ])->where('id', $id)->first();

                if (!$guru) {
                    return back()->with('error', 'Data guru tidak ditemukan untuk akun ini.');
                }

                return view('home', compact('guru'));

            case 'walas':
                // Wali kelas bisa lihat siswanya + guru pengajar di kelasnya
                $walas = walas::with([
                    'kelas.siswa',
                    'kbm.guru'
                ])->where('idguru', $id)->first();

                if (!$walas) {
                    return back()->with('error', 'Data wali kelas tidak ditemukan untuk akun ini.');
                }

                return view('home', compact('walas'));

            case 'siswa':
                // Siswa melihat data dirinya + wali kelas + guru
                $siswa = siswa::with(['kelas.walas.kbm.guru'])->where('id', $id)->first();

                if (!$siswa) {
                    return back()->with('error', 'Data siswa tidak ditemukan untuk akun ini.');
                }

                return view('home', compact('siswa'));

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
