<?php

namespace Database\Seeders;

use App\Models\kbm;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\siswa;
use App\Models\admin;
use App\Models\guru;
use App\Models\konten;
use App\Models\walas;
use App\Models\kelas;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dummy user Laravel default
        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Tambah akun login admin & guru
        admin::factory()->dataadmin1()->create(); // username: admin, pass: admin
        admin::factory()->dataadmin2()->create(); // username: guru, pass: guru

        // Dummy konten
        konten::factory()->count(5)->create();

        // Buat 5 guru & 25 siswa
        $gurus  = guru::factory(5)->create();
        $siswas = siswa::factory(25)->create();

        // Pilih 3 guru random untuk jadi walas
        $guruRandom = $gurus->random(3);

foreach ($guruRandom as $guru) {
    walas::factory()->create([
        'idguru' => $guru->idguru, // guru yang dipilih
    ]);
}

        // Ambil semua id walas
        $waliKelasIds = walas::pluck('idwalas')->toArray();

        // Acak siswa biar distribusi random
        $randomSiswas = $siswas->shuffle();

        // Bagi siswa jadi kelompok sesuai jumlah walas
        $chunks = $randomSiswas->chunk(
            ceil($randomSiswas->count() / count($waliKelasIds))
        );

        // Masukkan siswa ke tiap kelas
        foreach ($waliKelasIds as $index => $idwalas) {
            if (isset($chunks[$index])) {
                foreach ($chunks[$index] as $siswa) {
                    kelas::create([
                        'idwalas' => $idwalas,
                        'idsiswa' => $siswa->idsiswa
                    ]);
                }
            }
        }
        kbm::factory(5)->create();
    }
}
