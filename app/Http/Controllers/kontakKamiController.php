<?php

namespace App\Http\Controllers;

use App\Models\kontakKamiModel;
use Illuminate\Http\Request;

class kontakKamiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = kontakKamiModel::first();
        return view('admin.kontak_kami', compact('data'));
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
        $data = $request->id ? kontakKamiModel::find($request->id) : kontakKamiModel::first();

        if (!$data) {
            kontakKamiModel::create([
                'contact' => $request->contact ?? '',
                'address' => $request->address ?? '',
                'schedule' => $request->schedule ?? '',
            ]);

            return redirect()->back()->with(['success' => 'Konten Kontak Kami Berhasil Ditambahkan']);
        }

        $data->contact = $request->contact ?? '';
        $data->address = $request->address ?? '';
        $data->schedule = $request->schedule ?? '';
        $data->save();

        return redirect()->back()->with(['success' => 'Konten Kontak Kami Berhasil Diperbarui']);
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
