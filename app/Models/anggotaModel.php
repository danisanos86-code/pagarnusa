<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class anggotaModel extends Model
{
    use HasFactory;
    protected $table = 'anggota';

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'alamat',
        'asal_ranting',
        'no_hp',
        'nik',
        'pekerjaan',
        'sabuk_saat_ini',
        'sabuk_tujuan',
        'metode_pembayaran',
        'qris_id',
        'bukti_pembayaran',
        'status',
        'status_pendaftaran',
        'id_anggota',
        'jenis_pendaftaran',
    ];

    public static function ensurePendaftaranColumns(): void
    {
        try {
            if (!Schema::hasTable('anggota')) {
                return;
            }
            $needsColumns = !Schema::hasColumn('anggota', 'jenis_pendaftaran')
                || !Schema::hasColumn('anggota', 'asal_ranting')
                || !Schema::hasColumn('anggota', 'sabuk_saat_ini')
                || !Schema::hasColumn('anggota', 'sabuk_tujuan')
                || !Schema::hasColumn('anggota', 'status_pendaftaran')
                || !Schema::hasColumn('anggota', 'metode_pembayaran')
                || !Schema::hasColumn('anggota', 'qris_id')
                || !Schema::hasColumn('anggota', 'bukti_pembayaran');

            if ($needsColumns) {
                Schema::table('anggota', function (Blueprint $table) {
                    if (!Schema::hasColumn('anggota', 'jenis_pendaftaran')) {
                        $table->string('jenis_pendaftaran')->default('pagar_nusa')->after('id_anggota');
                    }
                    if (!Schema::hasColumn('anggota', 'asal_ranting')) {
                        $table->string('asal_ranting')->nullable()->after('alamat');
                    }
                    if (!Schema::hasColumn('anggota', 'sabuk_saat_ini')) {
                        $table->string('sabuk_saat_ini')->nullable()->after('pekerjaan');
                    }
                    if (!Schema::hasColumn('anggota', 'sabuk_tujuan')) {
                        $table->string('sabuk_tujuan')->nullable()->after('sabuk_saat_ini');
                    }
                    if (!Schema::hasColumn('anggota', 'metode_pembayaran')) {
                        $table->string('metode_pembayaran')->nullable()->after('sabuk_tujuan');
                    }
                    if (!Schema::hasColumn('anggota', 'qris_id')) {
                        $table->unsignedBigInteger('qris_id')->nullable()->after('metode_pembayaran');
                    }
                    if (!Schema::hasColumn('anggota', 'bukti_pembayaran')) {
                        $table->string('bukti_pembayaran')->nullable()->after('qris_id');
                    }
                    if (!Schema::hasColumn('anggota', 'status_pendaftaran')) {
                        $table->string('status_pendaftaran')->default('menunggu')->after('status');
                    }
                });
            }
        } catch (\Throwable $e) {
            // Abaikan jika koneksi DB tidak tersedia.
        }
    }
}
