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
            'caption' => 'required|string|max:255',
            'photo' => 'required|image|max:5120',
        ]);

        $filename = $request->photo->store('galeri', 'public');

        Photo::create([
            'filename' => $filename,
            'caption' => $request->caption,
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
}
