<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class siswa extends Model
{
    use HasFactory;

    protected $table = 'datasiswa';
    protected $primaryKey = 'idsiswa';
    public $timestamps = true;

    protected $fillable = [
        'id',    // FK ke dataadmin
        'nama',
        'tb',
        'bb'
    ];

    // Relasi ke akun admin
    public function admin() {
        return $this->belongsTo(admin::class, 'id');
    }

    // Relasi ke kelas (1 siswa punya 1 kelas)
    public function kelas() {
        return $this->hasOne(kelas::class, 'idsiswa', 'idsiswa');
    }
}
