<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class anggotaModel extends Model
{
    use HasFactory;
    protected $table = 'anggota';

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'nik',
        'pekerjaan',
        'status',
        'id_anggota'
    ];
}
