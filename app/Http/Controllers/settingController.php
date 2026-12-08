<?php

namespace App\Http\Controllers;

use App\Models\contentBerandaModel;
use App\Models\embedLinkModel;
use App\Models\visiMisiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class settingController extends Controller
{
    public function embed_link()
    {
        $link_youtube = embedLinkModel::where('jenis', 'youtube')->first();
        $link_wa = embedLinkModel::where('jenis', 'wa')->first();
        $link_pendaftaran_pn = embedLinkModel::where('jenis', 'pendaftaran_pn')->first();
        $link_pendaftaran_ikt = embedLinkModel::where('jenis', 'pendaftaran_ikt')->first();
        $link_maps = embedLinkModel::where('jenis', 'maps')->first();

        return view('admin.embed_link', compact(
            'link_youtube',
            'link_wa',
            'link_pendaftaran_pn',
            'link_pendaftaran_ikt',
            'link_maps'
        ));
    }

    public function embed_link_proccess(Request $request)
    {
        embedLinkModel::updateOrCreate(
            ['jenis' => 'wa'],
            [
                'link' => $request->link_wa ?? '',
                'pesan' => $request->pesan ?? '',
            ]
        );

        embedLinkModel::updateOrCreate(
            ['jenis' => 'youtube'],
            [
                'link' => $request->link_youtube ?? '',
                'pesan' => null,
            ]
        );

        embedLinkModel::updateOrCreate(
            ['jenis' => 'pendaftaran_pn'],
            [
                'link' => $request->link_pendaftaran_pn ?? '',
                'pesan' => $request->pesan_pendaftaran_pn ?? '',
            ]
        );

        embedLinkModel::updateOrCreate(
            ['jenis' => 'pendaftaran_ikt'],
            [
                'link' => $request->link_pendaftaran_ikt ?? '',
                'pesan' => $request->pesan_pendaftaran_ikt ?? '',
            ]
        );

        embedLinkModel::updateOrCreate(
            ['jenis' => 'maps'],
            [
                'link' => $request->link_maps ?? '',
                'pesan' => null,
            ]
        );

        return redirect()->route('embed_link')->with(['success' => 'Pengaturan Embed Link & Pendaftaran Berhasil Disimpan']);
    }

    public function header()
    {
        $data = contentBerandaModel::first();
        return view('admin.header', compact('data'));
    }

    public function header_proccess(Request $request)
    {
        $data = $request->id ? contentBerandaModel::find($request->id) : contentBerandaModel::first();

        if (!$data) {
            $fotoPath = 'assets/images/logo-pagar-nusa.png';
            if ($request->hasFile('foto')) {
                $image = $request->file('foto');
                $new_image = rand() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('assets/images/beranda'), $new_image);
                $fotoPath = 'assets/images/beranda/' . $new_image;
            }

            contentBerandaModel::create([
                'header' => $request->judul,
                'foto' => $fotoPath,
                'content' => $request->content ?? '',
            ]);

            return redirect()->route('header')->with(['success' => 'Konten Header Berhasil Ditambahkan']);
        }

        $data->header = $request->judul;
        $data->content = $request->content ?? '';
        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            $destination = public_path($data->foto);
            if ($data->foto && str_starts_with($data->foto, 'assets/images/beranda/') && File::exists($destination)) {
                File::delete($destination);
            }
            $file_image = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/images/beranda/'), $file_image);
            $data->foto = 'assets/images/beranda/' . $file_image;
        }
        $data->save();

        return redirect()->route('header')->with(['success' => 'Konten Header Berhasil Diperbarui']);
    }

    public function visi_misi()
    {
        return redirect()->route('header');
    }

    public function visi_misi_proccess(Request $request)
    {
        visiMisiModel::updateOrCreate(
            ['jenis' => 'visi'],
            ['visi_misi' => $request->visi ?? '']
        );

        visiMisiModel::updateOrCreate(
            ['jenis' => 'misi'],
            ['visi_misi' => $request->misi ?? '']
        );

        return redirect()->route('visi_misi')->with(['success' => 'Visi & Misi Berhasil Diperbarui']);
    }
}
