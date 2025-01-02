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
        return view('admin.embed_link', compact('link_youtube', 'link_wa'));
    }


    public function embed_link_proccess(Request $request)
    {
        if ($request->wa_id == null || $request->wa_id == '' || $request->youtube_id == null || $request->youtube_id == '') {
            embedLinkModel::create([
                'jenis' => 'wa',
                'link'  => $request->link_wa,
                'pesan'  => $request->pesan
            ]);

            embedLinkModel::create([
                'jenis' => 'youtube',
                'link'  => $request->link_youtube,
            ]);
            return redirect()->route('embed_link')->with(['success' => 'Embed Link Berhasil Ditambahkan']);
        } else {
            $data_wa = embedLinkModel::find($request->wa_id);
            $data_wa->jenis = 'wa';
            $data_wa->link = $request->link_wa;
            $data_wa->pesan = $request->pesan;
            $data_wa->update();


            $data_youtube = embedLinkModel::find($request->youtube_id);
            $data_youtube->jenis = 'youtube';
            $data_youtube->link = $request->link_youtube;
            $data_youtube->update();

            return redirect()->route('embed_link')->with(['success' => 'Embed Link Berhasil Diperbarui']);
        }
    }


    public function header()
    {
        $data = contentBerandaModel::first();
        return view('admin.header', compact('data'));
    }


    public function header_proccess(Request $request)
    {
        if ($request->id == null || $request->id == '') {
            if ($request->hasFile('foto')) {
                $image = $request->file('foto');
                $new_image = rand() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('assets/images/beranda'), $new_image);

                contentBerandaModel::create([
                    'header' => $request->judul,
                    'foto' => 'assets/images/beranda/' . $new_image,
                    'content'  => $request->content
                ]);
            }

            return redirect()->route('header')->with(['success' => 'Konten Header Berhasil Ditambahkan']);
        } else {
            $data = contentBerandaModel::find($request->id);
            $data->header = $request->judul;
            $data->content = $request->content;
            if ($request->hasfile('foto')) {
                $image = $request->file('foto');
                $destination = $data->foto;
                if (File::exists($destination)) {
                    File::delete($destination);
                }
                $file_image = rand() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('assets/images/beranda/'), $file_image);
                $data->foto = 'assets/images/beranda/' . $file_image;
            }
            $data->update();
            return redirect()->route('header')->with(['success' => 'Konten Header Berhasil Diperbarui']);
        }
    }


    public function visi_misi()
    {
        $visi = visiMisiModel::where('jenis', 'visi')->first();
        $misi = visiMisiModel::where('jenis', 'misi')->first();
        return view('admin.visi_misi', compact('visi', 'misi'));
    }


    public function visi_misi_proccess(Request $request)
    {
        if ($request->visi_id == null || $request->visi_id == '' || $request->misi_id == null || $request->misi_id == '') {
            visiMisiModel::create([
                'jenis' => 'visi',
                'visi_misi'  => $request->visi
            ]);

            visiMisiModel::create([
                'jenis' => 'misi',
                'visi_misi'  => $request->misi
            ]);
            return redirect()->route('visi_misi')->with(['success' => 'Visi Misi Berhasil Ditambahkan']);
        } else {
            $data_visi = visiMisiModel::find($request->visi_id);
            $data_visi->jenis = 'visi';
            $data_visi->visi_misi = $request->visi;
            $data_visi->update();


            $data_misi = visiMisiModel::find($request->misi_id);
            $data_misi->jenis = 'misi';
            $data_misi->visi_misi = $request->misi;
            $data_misi->update();

            return redirect()->route('visi_misi')->with(['success' => 'Visi Misi Berhasil Diperbarui']);
        }
    }
}
