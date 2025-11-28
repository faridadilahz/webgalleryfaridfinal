<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;

class DashboardController extends Controller
{
    public function index()
    {
        $photos = Photo::latest()->get();
        return view('dashboard', compact('photos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'caption' => 'required|string|max:255',
            'photo'   => 'required|image|max:5120',
        ]);

        $filename = $request->photo->store('galeri', 'public');

        Photo::create([
            'filename' => $filename,
            'title'    => $request->title,
            'caption'  => $request->caption,
        ]);

        return back()->with('success', 'Foto berhasil diupload!');
    }

    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);
        \Storage::disk('public')->delete($photo->filename);
        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus!');
    }

    public function show($id)
{
    $photo = Photo::findOrFail($id);

    // Jika request meminta JSON → kirim data API
    if (request()->wantsJson()) {
        return response()->json([
            'id' => $photo->id,
            'title' => $photo->title,
            'caption' => $photo->caption,
            'filename' => asset('storage/' . $photo->filename),
            'created_at' => $photo->created_at,
            'updated_at' => $photo->updated_at,
        ]);
    }

    // Jika bukan minta JSON → tampilkan halaman HTML
    return view('galeri_show', compact('photo'));
}


}
