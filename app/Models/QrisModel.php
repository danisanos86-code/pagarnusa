<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class QrisModel extends Model
{
    use HasFactory;

    protected $table = 'qris';

    protected $fillable = [
        'nama',
        'nominal',
        'gambar',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function ensureTable(): void
    {
        try {
            if (!Schema::hasTable('qris')) {
                Schema::create('qris', function (Blueprint $table) {
                    $table->id();
                    $table->string('nama');
                    $table->string('nominal')->nullable();
                    $table->string('gambar');
                    $table->text('keterangan')->nullable();
                    $table->boolean('is_active')->default(true);
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Abaikan jika DB belum terhubung (mis. saat CLI tanpa DB).
        }
    }
}
