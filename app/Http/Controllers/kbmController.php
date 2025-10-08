<?php

namespace App\Http\Controllers;

use App\Models\kbm;
use App\Models\guru;
use App\Models\walas;
use Illuminate\Http\Request;

class kbmController extends Controller
{
    // 🔹 Menampilkan semua jadwal
    public function index()
    {
        $jadwals = kbm::with(['guru', 'walas'])->get();
        return view('jadwal.index', compact('jadwals'));
    }

    // 🔹 Menampilkan jadwal berdasarkan guru tertentu
    public function showByGuru($idguru)
    {
        $guru = guru::with(['kbm.walas'])->findOrFail($idguru);
        return view('jadwal.guru', compact('guru'));
    }

    // 🔹 Menampilkan jadwal berdasarkan kelas (walas) tertentu
    public function showByKelas($idwalas)
    {
        $kelas = walas::with(['kbm.guru'])->findOrFail($idwalas);
        return view('jadwal.kelas', compact('kelas'));
    }
}
