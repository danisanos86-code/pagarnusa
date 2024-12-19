<?php

namespace App\Http\Controllers;

use App\Models\anggotaModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class anggotaController extends Controller
{
    public function index()
    {
        $anggota = anggotaModel::orderBy('id_anggota', 'asc')->get();

        return view('admin.anggota', compact('anggota'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
{
    date_default_timezone_set('Asia/Jakarta');
    $anggotaCount = anggotaModel::count() + 1;
    $nomorUrut = str_pad($anggotaCount, 2, '0', STR_PAD_LEFT);

    
    $tanggal = date('d');
    $bulan = date('m');
    $tahun = date('Y');

    
    $idAnggota = $nomorUrut . $tanggal . $bulan . $tahun;

    
    anggotaModel::create([
        'nama' => $request->nama,
        'tanggal_lahir' => $request->tanggal_lahir,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        'nik' => $request->nik,
        'pekerjaan' => $request->pekerjaan,
        'status' => true,
        'id_anggota' => $idAnggota,
    ]);

    return redirect()->route('anggota.index');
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
        $data = anggotaModel::find($id);
        $data->nama = $request->nama;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->alamat = $request->alamat;
        $data->no_hp = $request->no_hp;
        $data->nik = $request->nik;
        $data->pekerjaan = $request->pekerjaan;
        $data->status = $request->status;
        $data->update();

        return redirect()->route('anggota.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = anggotaModel::find($id);
        $data->delete();

        return redirect()->route('anggota.index');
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

        return redirect()->back();
    }
}
