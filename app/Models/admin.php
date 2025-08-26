<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class admin extends Model
{
    //
    protected $table = 'dataadmin';
    protected $fillable = ['username', 'password', 'role'];
    protected $primaryKey = 'id';

    public function siswa() {
        return $this->hasOne(siswa::class, 'id');
    }

    public function guru() {
        return $this->hasOne(guru::class, 'id');
    }

    use HasFactory;
}
