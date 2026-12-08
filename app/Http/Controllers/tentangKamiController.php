<?php

namespace App\Http\Controllers;

use App\Models\tentangKamiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class tentangKamiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = tentangKamiModel::first();
        return view('admin.tentang_kami', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->id ? tentangKamiModel::find($request->id) : tentangKamiModel::first();

        if (!$data) {
            $fotoPath = 'assets/images/logo-pagar-nusa.png';
            if ($request->hasFile('foto')) {
                $image = $request->file('foto');
                $new_image = rand() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('assets/images/tentang_kami'), $new_image);
                $fotoPath = 'assets/images/tentang_kami/' . $new_image;
            }

            tentangKamiModel::create([
                'foto' => $fotoPath,
                'tentang_kami' => $request->tentang_kami ?? '',
                'motivating' => $request->motivating ?? '',
                'healing' => $request->healing ?? '',
                'refreshing' => $request->refreshing ?? '',
            ]);

            return redirect()->back()->with(['success' => 'Konten Sejarah Pagar Nusa Berhasil Ditambahkan']);
        }

        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            $destination = public_path($data->foto);
            if ($data->foto && str_starts_with($data->foto, 'assets/images/tentang_kami/') && File::exists($destination)) {
                File::delete($destination);
            }
            $file_image = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/images/tentang_kami/'), $file_image);
            $data->foto = 'assets/images/tentang_kami/' . $file_image;
        }
        $data->tentang_kami = $request->tentang_kami ?? '';
        $data->motivating = $request->motivating ?? '';
        $data->healing = $request->healing ?? '';
        $data->refreshing = $request->refreshing ?? '';
        $data->save();

        return redirect()->back()->with(['success' => 'Konten Sejarah Pagar Nusa Berhasil Diperbarui']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
