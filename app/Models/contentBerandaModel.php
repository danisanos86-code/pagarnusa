<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contentBerandaModel extends Model
{
    use HasFactory;
    protected $table = 'content_beranda';

    protected $fillable = [
        'header',
        'content',
        'foto'
    ];
}
