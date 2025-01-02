<?php

namespace App\Http\Controllers;

use App\Models\anggotaModel;
use App\Models\artikelModel;
use App\Models\BankTransfer;
use App\Models\Brand;
use App\Models\contentBerandaModel;
use App\Models\Deposit;
use App\Models\embedLinkModel;
use App\Models\kontakKamiModel;
use App\Models\Product;
use App\Models\Order;
use App\Models\orderDetail;
use App\Models\tentangKamiModel;
use App\Models\TOS;
use App\Models\Tutorial;
use App\Models\User;
use App\Models\videoModel;
use App\Models\visiMisiModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function index()
    {
        $total_anggota_aktif = anggotaModel::where('status', true)->count();
        $total_anggota_nonaktif = anggotaModel::where('status', false)->count();

        $total_semua_anggota = $total_anggota_aktif + $total_anggota_nonaktif;

        $presentase_aktif = ($total_anggota_aktif != 0) ? ($total_anggota_aktif / $total_semua_anggota) * 100 : 0;
        $presentase_nonaktif = ($total_anggota_nonaktif != 0) ? ($total_anggota_nonaktif / $total_semua_anggota) * 100 : 0;

        return view('admin.dashboard', compact('total_anggota_aktif', 'total_anggota_nonaktif', 'total_semua_anggota', 'presentase_aktif', 'presentase_nonaktif'));
    }

    public function landing_page()
    {
        $link_youtube = embedLinkModel::where('jenis', 'youtube')->first();
        $link_wa = embedLinkModel::where('jenis', 'wa')->first();
        $data = contentBerandaModel::first();
        $tentang_kami = tentangKamiModel::first();
        $kontak_kami = kontakKamiModel::first();
        $artikel = artikelModel::orderBy('created_at', 'desc')->get();
        $video = videoModel::orderBy('created_at', 'desc')->get();
        $visi = visiMisiModel::where('jenis', 'visi')->first();
        $misi = visiMisiModel::where('jenis', 'misi')->first();

        return view('template.main', compact('link_youtube', 'video', 'tentang_kami', 'kontak_kami', 'artikel', 'link_wa', 'artikel', 'data', 'visi', 'misi'));
    }
}
