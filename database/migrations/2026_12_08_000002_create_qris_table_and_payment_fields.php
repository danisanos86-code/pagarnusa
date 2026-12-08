<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

        Schema::table('anggota', function (Blueprint $table) {
            if (!Schema::hasColumn('anggota', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->nullable()->after('sabuk_tujuan');
            }
            if (!Schema::hasColumn('anggota', 'qris_id')) {
                $table->unsignedBigInteger('qris_id')->nullable()->after('metode_pembayaran');
            }
            if (!Schema::hasColumn('anggota', 'bukti_pembayaran')) {
                $table->string('bukti_pembayaran')->nullable()->after('qris_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            foreach (['metode_pembayaran', 'qris_id', 'bukti_pembayaran'] as $col) {
                if (Schema::hasColumn('anggota', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::dropIfExists('qris');
    }
};
