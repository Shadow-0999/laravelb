<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class guru extends Model
{
    use HasFactory;

    protected $table = 'dataguru'; 
    protected $primaryKey = 'idguru';
    public $timestamps = true;

    // kolom yang bisa diisi mass-assignment
    protected $fillable = ['id', 'nama', 'mapel'];

    // relasi ke admin (FK = id)
    public function admin()
    {
        return $this->belongsTo(admin::class, 'id');
    }

    // relasi ke walas (FK = idguru)
    public function walas()
    {
        return $this->hasOne(walas::class, 'idguru', 'idguru');
    }
    public function kbm()
{
    return $this->hasMany(kbm::class, 'idguru', 'idguru');
}

}
