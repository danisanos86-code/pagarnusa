<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kontakKamiModel extends Model
{
    protected $table = 'kontak_kami';

    protected $fillable = [
        'contact',
        'address',
        'schedule'
    ];
}
