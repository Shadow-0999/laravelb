<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class siswa extends Model
{
    //
    protected $table = 'datasiswa';
    protected $fillable = [
        'id',
        'nama',
        'tb',
        'bb'
    ];
    protected $primaryKey = 'idsiswa';

    public function admin() {
        return $this->belongsTo(admin::class, 'id');
    }
    
    use HasFactory;
}
