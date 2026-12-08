<?php

namespace App\Http\Controllers;

use App\Models\artikelModel;
use App\Models\embedLinkModel;
use App\Models\kontakKamiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class artikelController extends Controller
{
    public function index()
    {
        $artikel = artikelModel::all();

        return view('admin.artikel', compact('artikel'));
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $new_image = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/images/photo'), $new_image);

            artikelModel::create([
                'judul' => $request->judul,
                'photo' => 'assets/images/photo/' . $new_image,
                'content' => $request->content
            ]);
        }

        return redirect()->route('artikel.index');
    }

    public function show($id)
    {
        $artikel = artikelModel::find($id);
        if (!$artikel) {
            abort(404);
        }
        $link_wa = embedLinkModel::where('jenis', 'wa')->first();
        $kontak_kami = kontakKamiModel::first();
        $related_news = artikelModel::where('id', '!=', $id)->orderBy('created_at', 'desc')->limit(3)->get();

        return view('template.artikel-detail', compact('artikel', 'link_wa', 'kontak_kami', 'related_news'));
    }

    public function edit(artikelModel $artikel)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $data = artikelModel::find($id);

        $data->judul = $request->judul;

        if ($request->hasfile('photo')) {
            $image = $request->file('photo');
            $destination = $data->photo;
            if (File::exists($destination)) {
                File::delete($destination);
            }
            $file_image = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/images/photo/'), $file_image);
            $data->photo = 'assets/images/photo/' . $file_image;
        }

        $data->content = $request->content;

        $data->update();

        return redirect()->route('artikel.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = artikelModel::find($id);
        if ($data) {
            $location = public_path($data->photo);
            if ($data->photo && File::exists($location)) {
                File::delete($location);
            }
            $data->delete();
        }

        return redirect()->route('artikel.index');
    }
}
