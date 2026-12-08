<?php

namespace App\Http\Controllers;

use App\Models\anggotaModel;
use App\Models\artikelModel;
use App\Models\contentBerandaModel;
use App\Models\embedLinkModel;
use App\Models\kontakKamiModel;
use App\Models\QrisModel;
use App\Models\tentangKamiModel;
use App\Models\videoModel;
use App\Models\visiMisiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    private function getSyncedSiteData(): array
    {
        return [
            'data' => contentBerandaModel::first(),
            'tentang_kami' => tentangKamiModel::first(),
            'kontak_kami' => kontakKamiModel::first(),
            'visi' => visiMisiModel::where('jenis', 'visi')->first(),
            'misi' => visiMisiModel::where('jenis', 'misi')->first(),
            'link_youtube' => embedLinkModel::where('jenis', 'youtube')->first(),
            'link_wa' => embedLinkModel::where('jenis', 'wa')->first(),
            'link_pendaftaran_pn' => embedLinkModel::where('jenis', 'pendaftaran_pn')->first(),
            'link_pendaftaran_ikt' => embedLinkModel::where('jenis', 'pendaftaran_ikt')->first(),
            'link_maps' => embedLinkModel::where('jenis', 'maps')->first(),
        ];
    }

    public function index()
    {
        anggotaModel::ensurePendaftaranColumns();
        QrisModel::ensureTable();

        $total_anggota_aktif = anggotaModel::where('status', true)->count();
        $total_anggota_nonaktif = anggotaModel::where('status', false)->count();
        $total_semua_anggota = $total_anggota_aktif + $total_anggota_nonaktif;

        $presentase_aktif = ($total_semua_anggota != 0) ? round(($total_anggota_aktif / $total_semua_anggota) * 100, 1) : 0;
        $presentase_nonaktif = ($total_semua_anggota != 0) ? round(($total_anggota_nonaktif / $total_semua_anggota) * 100, 1) : 0;

        $total_pendaftaran_pn = anggotaModel::where('jenis_pendaftaran', 'pagar_nusa')
            ->orWhereNull('jenis_pendaftaran')
            ->count();
        $total_pendaftaran_ikt = anggotaModel::where('jenis_pendaftaran', 'imtihan')->count();
        $menunggu_verifikasi = anggotaModel::where('status_pendaftaran', 'menunggu')->count();

        $total_artikel = artikelModel::count();
        $total_video = videoModel::count();
        $anggota_terbaru = anggotaModel::orderBy('created_at', 'desc')->limit(5)->get();
        $artikel_terbaru = artikelModel::orderBy('created_at', 'desc')->limit(4)->get();
        $qrisList = QrisModel::orderBy('created_at', 'desc')->get();

        $siteData = $this->getSyncedSiteData();

        return view('admin.dashboard', array_merge($siteData, compact(
            'total_anggota_aktif',
            'total_anggota_nonaktif',
            'total_semua_anggota',
            'presentase_aktif',
            'presentase_nonaktif',
            'total_pendaftaran_pn',
            'total_pendaftaran_ikt',
            'menunggu_verifikasi',
            'total_artikel',
            'total_video',
            'anggota_terbaru',
            'artikel_terbaru',
            'qrisList'
        )));
    }

    public function landing_page()
    {
        $siteData = $this->getSyncedSiteData();
        $artikel = artikelModel::orderBy('created_at', 'desc')->get();
        $video = videoModel::orderBy('created_at', 'desc')->get();

        return view('template.main', array_merge($siteData, compact('artikel', 'video')));
    }

    public function pendaftaran_pagar_nusa()
    {
        $siteData = $this->getSyncedSiteData();
        $jenisPendaftaran = 'pagar_nusa';
        $qrisList = collect();

        return view('template.pendaftaran', array_merge($siteData, compact('jenisPendaftaran', 'qrisList')));
    }

    public function pendaftaran_imtihan()
    {
        QrisModel::ensureTable();
        $siteData = $this->getSyncedSiteData();
        $jenisPendaftaran = 'imtihan';
        $qrisList = QrisModel::where('is_active', true)->orderBy('created_at', 'desc')->get();

        return view('template.pendaftaran', array_merge($siteData, compact('jenisPendaftaran', 'qrisList')));
    }

    public function pendaftaran_store(Request $request)
    {
        anggotaModel::ensurePendaftaranColumns();
        QrisModel::ensureTable();
        date_default_timezone_set('Asia/Jakarta');

        $rules = [
            'jenis_pendaftaran' => 'required|in:pagar_nusa,imtihan',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required|string|max:20',
            'asal_ranting' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'nik' => 'nullable|string|max:50',
        ];

        if ($request->input('jenis_pendaftaran') === 'imtihan') {
            $rules['sabuk_saat_ini'] = 'required|string|max:100';
            $rules['sabuk_tujuan'] = 'required|string|max:100';
            $rules['metode_pembayaran'] = 'required|in:tunai,qris';
            $rules['qris_id'] = 'nullable|integer';
            $rules['bukti_pembayaran'] = 'required_if:metode_pembayaran,qris|nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096';
        }

        $messages = [
            'nama.required' => 'Nama Lengkap wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal Lahir wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'asal_ranting.required' => 'Asal Ranting / Desa / Sekolah wajib diisi.',
            'pekerjaan.required' => 'Pekerjaan / Status Pelajar wajib diisi.',
            'alamat.required' => 'Alamat Lengkap wajib diisi.',
            'sabuk_saat_ini.required' => 'Tingkat Sabuk Saat Ini wajib diisi.',
            'sabuk_tujuan.required' => 'Tingkat Tujuan Imtihan wajib diisi.',
            'metode_pembayaran.required' => 'Metode Pembayaran (Tunai atau QRIS) wajib dipilih.',
            'bukti_pembayaran.required_if' => 'Bukti pembayaran wajib diunggah untuk pembayaran via QRIS.',
        ];

        $validated = $request->validate($rules, $messages);

        $jenis = $validated['jenis_pendaftaran'];
        $nextNum = (anggotaModel::max('id') ?? 0) + 1;
        $nomorUrut = str_pad($nextNum, 2, '0', STR_PAD_LEFT);
        $prefix = $jenis === 'imtihan' ? 'IKT-' : 'PN-';
        $idAnggota = $prefix . $nomorUrut . date('dmY');

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $dir = public_path('assets/images/bukti_pembayaran');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('bukti_pembayaran');
            $filename = $idAnggota . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $buktiPath = 'assets/images/bukti_pembayaran/' . $filename;
        }

        anggotaModel::create([
            'nama' => $validated['nama'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'alamat' => $validated['alamat'],
            'asal_ranting' => $validated['asal_ranting'],
            'no_hp' => $validated['no_hp'],
            'nik' => $validated['nik'] ?? '-',
            'pekerjaan' => $validated['pekerjaan'],
            'sabuk_saat_ini' => $validated['sabuk_saat_ini'] ?? null,
            'sabuk_tujuan' => $validated['sabuk_tujuan'] ?? null,
            'metode_pembayaran' => $validated['metode_pembayaran'] ?? null,
            'qris_id' => $validated['qris_id'] ?? null,
            'bukti_pembayaran' => $buktiPath,
            'status' => false,
            'status_pendaftaran' => 'menunggu',
            'jenis_pendaftaran' => $jenis,
            'id_anggota' => $idAnggota,
        ]);

        $waLink = embedLinkModel::where('jenis', 'wa')->first();
        $waUrl = null;
        if (!empty($waLink?->link)) {
            $judul = $jenis === 'imtihan'
                ? 'PENDAFTARAN IMTIHAN KENAIKAN TINGKAT'
                : 'PENDAFTARAN ANGGOTA BARU PAGAR NUSA';
            $extra = $jenis === 'imtihan'
                ? "\n*Sabuk Saat Ini:* " . ($validated['sabuk_saat_ini'] ?? '-')
                  . "\n*Tujuan Imtihan:* " . ($validated['sabuk_tujuan'] ?? '-')
                  . "\n*Pembayaran:* " . strtoupper($validated['metode_pembayaran'] ?? '-')
                : '';
            $pesan = "Assalamualaikum Admin PAC Pagar Nusa Kec. Rogojampi,\n\n"
                . "*{$judul}*\n"
                . "*ID Pendaftaran:* {$idAnggota}\n"
                . "*Nama:* {$validated['nama']}\n"
                . "*Tanggal Lahir:* {$validated['tanggal_lahir']}\n"
                . "*No. WA:* {$validated['no_hp']}\n"
                . "*Ranting/Desa/Sekolah:* {$validated['asal_ranting']}\n"
                . "*Pekerjaan/Status:* {$validated['pekerjaan']}{$extra}\n"
                . "*Alamat:* {$validated['alamat']}";
            $sep = str_contains($waLink->link, '?') ? '&' : '?';
            $waUrl = $waLink->link . $sep . 'text=' . rawurlencode($pesan);
        }

        return redirect()->back()->with([
            'success' => "Pendaftaran berhasil dikirim (ID: {$idAnggota}) dan tercatat di Manajemen Anggota Admin!",
            'wa_url' => $waUrl,
        ]);
    }
}
