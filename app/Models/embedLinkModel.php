<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class embedLinkModel extends Model
{
    use HasFactory;
    protected $table = 'embed_link';

    protected $fillable = [
        'jenis',
        'link',
        'pesan'
    ];
}
