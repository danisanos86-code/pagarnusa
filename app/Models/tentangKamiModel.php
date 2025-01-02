<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tentangKamiModel extends Model
{
    protected $table = 'tentang_kami';

    protected $fillable = [
        'foto',
        'tentang_kami',
        'motivating',
        'healing',
        'refreshing'
    ];
}
