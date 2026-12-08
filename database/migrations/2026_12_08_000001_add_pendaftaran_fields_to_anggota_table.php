<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
            if (!Schema::hasColumn('anggota', 'status_pendaftaran')) {
                $table->string('status_pendaftaran')->default('menunggu')->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $cols = ['jenis_pendaftaran', 'asal_ranting', 'sabuk_saat_ini', 'sabuk_tujuan', 'status_pendaftaran'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('anggota', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
