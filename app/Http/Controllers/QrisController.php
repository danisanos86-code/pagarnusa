<?php

namespace App\Http\Controllers;

use App\Models\QrisModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class QrisController extends Controller
{
    public function index()
    {
        QrisModel::ensureTable();
        $qris = QrisModel::orderBy('created_at', 'desc')->get();

        return view('admin.qris', compact('qris'));
    }

    public function store(Request $request)
    {
        QrisModel::ensureTable();

        $request->validate([
            'nama' => 'required|string|max:255',
            'nominal' => 'nullable|string|max:100',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'keterangan' => 'nullable|string',
        ]);

        $dir = public_path('assets/images/qris');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $image = $request->file('gambar');
        $filename = time() . '_' . rand(100, 999) . '.' . $image->getClientOriginalExtension();
        $image->move($dir, $filename);

        QrisModel::create([
            'nama' => $request->nama,
            'nominal' => $request->nominal,
            'gambar' => 'assets/images/qris/' . $filename,
            'keterangan' => $request->keterangan,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', 'Data QRIS berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        QrisModel::ensureTable();

        $request->validate([
            'nama' => 'required|string|max:255',
            'nominal' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'keterangan' => 'nullable|string',
        ]);

        $data = QrisModel::findOrFail($id);
        $data->nama = $request->nama;
        $data->nominal = $request->nominal;
        $data->keterangan = $request->keterangan;
        $data->is_active = (bool) $request->input('is_active', true);

        if ($request->hasFile('gambar')) {
            $oldPath = public_path($data->gambar);
            if ($data->gambar && File::exists($oldPath)) {
                File::delete($oldPath);
            }
            $dir = public_path('assets/images/qris');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $image = $request->file('gambar');
            $filename = time() . '_' . rand(100, 999) . '.' . $image->getClientOriginalExtension();
            $image->move($dir, $filename);
            $data->gambar = 'assets/images/qris/' . $filename;
        }

        $data->save();

        return redirect()->back()->with('success', 'Data QRIS berhasil diperbarui.');
    }

    public function destroy($id)
    {
        QrisModel::ensureTable();

        $data = QrisModel::find($id);
        if ($data) {
            $path = public_path($data->gambar);
            if ($data->gambar && File::exists($path)) {
                File::delete($path);
            }
            $data->delete();
        }

        return redirect()->back()->with('success', 'Data QRIS berhasil dihapus.');
    }
}
