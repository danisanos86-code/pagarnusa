<?php

namespace App\Http\Controllers;

use App\Models\videoModel;
use Illuminate\Http\Request;

class videoController extends Controller
{
    public function index()
    {
        $video = videoModel::orderBy('created_at', 'asc')->get();

        return view('admin.video', compact('video'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        videoModel::create([
            'judul' => $request->judul,
            'link' => $request->link
        ]);

        return redirect()->route('video.index');
    }


    public function show(videoModel $video)
    {
        //
    }

    public function edit(videoModel $video)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $data = videoModel::find($id);
        $data->judul = $request->judul;
        $data->link = $request->link;
        $data->update();

        return redirect()->route('video.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = videoModel::find($id);
        $data->delete();

        return redirect()->route('video.index');
    }
}
