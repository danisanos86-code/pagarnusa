<?php

use App\Http\Controllers\anggotaController;
use App\Http\Controllers\artikelController;
use App\Http\Controllers\berandaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\kontakKamiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\QrisController;
use App\Http\Controllers\settingController;
use App\Http\Controllers\tentangKamiController;
use App\Http\Controllers\videoController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'landing_page'])->name('home');
Route::get('/pendaftaran/pagar-nusa', [HomeController::class, 'pendaftaran_pagar_nusa'])->name('pendaftaran.pagar_nusa');
Route::get('/pendaftaran/imtihan-kenaikan-tingkat', [HomeController::class, 'pendaftaran_imtihan'])->name('pendaftaran.imtihan');
Route::post('/pendaftaran/submit', [HomeController::class, 'pendaftaran_store'])->name('pendaftaran.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/edit_profile_process', [anggotaController::class, 'edit_profile_process'])->name('edit_profile_process');
Route::get('/artikel/{id}', [artikelController::class, 'show'])->name('artikel');


Route::group(['prefix' => '/admin', 'middleware' => ['auth']], function () {
    Route::get('/', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/profile_admin', [anggotaController::class, 'profile_admin'])->name('profile_admin');
    Route::patch('/anggota/{id}/verifikasi', [anggotaController::class, 'verifikasi'])->name('anggota.verifikasi');
    Route::resource('anggota', anggotaController::class);
    Route::resource('setting', settingController::class);
    Route::resource('video', videoController::class);
    Route::resource('artikel', artikelController::class);
    Route::resource('qris', QrisController::class);
    Route::resource('setting_kontak_kami', kontakKamiController::class);
    Route::resource('setting_tentang_kami', tentangKamiController::class);

    Route::get('/setting_embed_link', [settingController::class, 'embed_link'])->name('embed_link');
    Route::post('/embed_link_proccess', [settingController::class, 'embed_link_proccess'])->name('embed_link_proccess');

    Route::get('/setting_visi_misi', [settingController::class, 'visi_misi'])->name('visi_misi');
    Route::post('/visi_misi_proccess', [settingController::class, 'visi_misi_proccess'])->name('visi_misi_proccess');

    Route::get('/setting_header', [settingController::class, 'header'])->name('header');
    Route::post('/header_proccess', [settingController::class, 'header_proccess'])->name('header_proccess');
});
