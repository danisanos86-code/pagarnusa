<?php

namespace App\Http\Controllers;

use App\Models\anggotaModel;
use App\Models\QrisModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class anggotaController extends Controller
{
    public function index(Request $request)
    {
        anggotaModel::ensurePendaftaranColumns();
        QrisModel::ensureTable();

        $activeTab = $request->get('jenis', 'pagar_nusa');
        if (!in_array($activeTab, ['pagar_nusa', 'imtihan'], true)) {
            $activeTab = 'pagar_nusa';
        }

        $anggota_pn = anggotaModel::where('jenis_pendaftaran', 'pagar_nusa')
            ->orWhereNull('jenis_pendaftaran')
            ->orderBy('created_at', 'desc')
            ->get();

        $anggota_ikt = anggotaModel::where('jenis_pendaftaran', 'imtihan')
            ->orderBy('created_at', 'desc')
            ->get();

        $qrisList = QrisModel::orderBy('created_at', 'desc')->get();

        return view('admin.anggota', compact('anggota_pn', 'anggota_ikt', 'activeTab', 'qrisList'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        anggotaModel::ensurePendaftaranColumns();
        date_default_timezone_set('Asia/Jakarta');

        $jenis = $request->input('jenis_pendaftaran', 'pagar_nusa');
        if (!in_array($jenis, ['pagar_nusa', 'imtihan'], true)) {
            $jenis = 'pagar_nusa';
        }

        $nextNum = (anggotaModel::max('id') ?? 0) + 1;
        $nomorUrut = str_pad($nextNum, 2, '0', STR_PAD_LEFT);
        $prefix = $jenis === 'imtihan' ? 'IKT-' : 'PN-';
        $idAnggota = $prefix . $nomorUrut . date('dmY');

        $statusPendaftaran = $request->input('status_pendaftaran', 'diterima');
        $isActive = $request->has('status')
            ? (bool) $request->input('status')
            : ($statusPendaftaran === 'diterima');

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
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'asal_ranting' => $request->asal_ranting,
            'no_hp' => $request->no_hp,
            'nik' => $request->nik ?: '-',
            'pekerjaan' => $request->pekerjaan ?: '-',
            'sabuk_saat_ini' => $request->sabuk_saat_ini,
            'sabuk_tujuan' => $request->sabuk_tujuan,
            'metode_pembayaran' => $jenis === 'imtihan' ? $request->input('metode_pembayaran', 'tunai') : null,
            'qris_id' => $jenis === 'imtihan' ? $request->input('qris_id') : null,
            'bukti_pembayaran' => $buktiPath,
            'status' => $isActive,
            'status_pendaftaran' => $statusPendaftaran,
            'jenis_pendaftaran' => $jenis,
            'id_anggota' => $idAnggota,
        ]);

        return redirect()->route('anggota.index', ['jenis' => $jenis])
            ->with('success', 'Data anggota pendaftaran berhasil ditambahkan.');
    }

    public function show(anggotaModel $anggota)
    {
        //
    }

    public function edit(anggotaModel $anggota)
    {
        //
    }

    public function update(Request $request, $id)
    {
        anggotaModel::ensurePendaftaranColumns();

        $data = anggotaModel::findOrFail($id);
        $data->nama = $request->nama;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->alamat = $request->alamat;
        $data->asal_ranting = $request->asal_ranting;
        $data->no_hp = $request->no_hp;
        $data->nik = $request->nik ?: '-';
        $data->pekerjaan = $request->pekerjaan ?: '-';
        $data->sabuk_saat_ini = $request->sabuk_saat_ini;
        $data->sabuk_tujuan = $request->sabuk_tujuan;
        $data->jenis_pendaftaran = $request->input('jenis_pendaftaran', $data->jenis_pendaftaran ?? 'pagar_nusa');
        $data->metode_pembayaran = $data->jenis_pendaftaran === 'imtihan'
            ? $request->input('metode_pembayaran', $data->metode_pembayaran ?? 'tunai')
            : null;
        $data->qris_id = $data->jenis_pendaftaran === 'imtihan'
            ? $request->input('qris_id', $data->qris_id)
            : null;
        $data->status_pendaftaran = $request->input('status_pendaftaran', $data->status_pendaftaran ?? 'menunggu');
        $data->status = (bool) $request->input('status', $data->status);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($data->bukti_pembayaran && File::exists(public_path($data->bukti_pembayaran))) {
                File::delete(public_path($data->bukti_pembayaran));
            }
            $dir = public_path('assets/images/bukti_pembayaran');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('bukti_pembayaran');
            $filename = ($data->id_anggota ?: 'IKT') . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data->bukti_pembayaran = 'assets/images/bukti_pembayaran/' . $filename;
        }

        $data->save();

        return redirect()->route('anggota.index', ['jenis' => $data->jenis_pendaftaran])
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function verifikasi(Request $request, $id)
    {
        anggotaModel::ensurePendaftaranColumns();

        $data = anggotaModel::findOrFail($id);
        $aksi = $request->input('status_pendaftaran', 'diterima');
        if (!in_array($aksi, ['menunggu', 'diterima', 'ditolak'], true)) {
            $aksi = 'diterima';
        }

        $data->status_pendaftaran = $aksi;
        if ($aksi === 'diterima') {
            $data->status = true;
        } elseif ($aksi === 'ditolak') {
            $data->status = false;
        }
        $data->save();

        return redirect()->route('anggota.index', ['jenis' => $data->jenis_pendaftaran ?? 'pagar_nusa'])
            ->with('success', 'Status pendaftaran anggota berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = anggotaModel::find($id);
        $jenis = $data?->jenis_pendaftaran ?? 'pagar_nusa';
        if ($data) {
            if ($data->bukti_pembayaran && File::exists(public_path($data->bukti_pembayaran))) {
                File::delete(public_path($data->bukti_pembayaran));
            }
            $data->delete();
        }

        return redirect()->route('anggota.index', ['jenis' => $jenis])
            ->with('success', 'Data anggota berhasil dihapus.');
    }

    public function profile_admin()
    {
        $data = User::find(Auth::user()->id);
        return view('admin.profile', [
            'title' => 'Profile',
            'data' => $data
        ]);
    }

    public function edit_profile_process(Request $request)
    {
        $data = User::find(Auth::user()->id);
        $data->name = $request->name;
        $data->email = $request->email;
        if ($request->password != null) {
            $data->password = Hash::make($request->password);
        }
        $data->update();

        return redirect()->back()->with('success', 'Profil admin berhasil diperbarui.');
    }
}
