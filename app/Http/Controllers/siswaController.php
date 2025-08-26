<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\siswa;
use App\Models\guru;

class siswaController extends Controller
{
    //
    public function home()
    {
        if (!session()->has('admin_id')) {
        return redirect()->route('login');
        }

        $role = session('admin_role');
        $id = session('admin_id');
        $daftarSiswa = siswa::all(); // Get all students for every role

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

    public function create()
    {
    return view('siswa.create');
    }

    public function store(Request $request)
    {
    siswa::create($request->only('nama', 'tb', 'bb'));
    return redirect()->route('home');
    }

    public function edit($id)
    {
    $siswa = siswa::findOrFail($id);
    return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
    $siswa = siswa::findOrFail($id);
    $siswa->update($request->only('nama', 'tb', 'bb'));
    return redirect()->route('home');
    }

    public function destroy($id)
    {
    $siswa = siswa::findOrFail($id);
    $siswa->delete();
    return redirect()->route('home');
    }
}
