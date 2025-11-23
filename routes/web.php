<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use App\Models\Photo;

Route::get('/galeri', function () {
    $photos = Photo::latest()->get();
    return view('galeri', compact('photos'));
});

Route::get('/galeri/{id}', [DashboardController::class, 'show']);


// ======================
// Landing Page
// ======================
Route::get('/beranda', function () {
    return view('landingpage');
});

// ======================
// Login
// ======================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// ======================
// Logout
// ======================
Route::get('/logout', function () {
    session()->flush();
    return redirect('/login')->with('success', 'Logout berhasil!');
});

// ======================
// Middleware manual untuk dashboard
// ======================
function mustLogin() {
    if (!session('is_admin')) {
        return redirect('/login')->with('error', 'Eits! Silakan login terlebih dahulu ya!');
    }
}

// ======================
// Dashboard
// ======================
Route::get('/dashboard', function () {
    if ($redirect = mustLogin()) return $redirect;
    return app(DashboardController::class)->index();
});

Route::post('/dashboard/upload', function () {
    if ($redirect = mustLogin()) return $redirect;
    return app(DashboardController::class)->store(request());
});

Route::delete('/dashboard/delete/{id}', function ($id) {
    if ($redirect = mustLogin()) return $redirect;
    return app(DashboardController::class)->destroy($id);
});

// ======================
// Edit Foto + Caption
// ======================
Route::get('/dashboard/edit/{id}', function($id) {
    if ($redirect = mustLogin()) return $redirect;

    $photo = \App\Models\Photo::findOrFail($id);
    return view('edit_photo', compact('photo'));
});

Route::post('/dashboard/edit/{id}', function(Request $request, $id) {
    if ($redirect = mustLogin()) return $redirect;

    $request->validate([
        'title'   => 'required|string|max:255',
        'caption' => 'required|string|max:255',
        'photo'   => 'nullable|image|max:5120'
    ]);

    $photo = \App\Models\Photo::findOrFail($id);

    // UPDATE JUDUL & CAPTION
    $photo->title = $request->title;
    $photo->caption = $request->caption;

    // UPDATE FOTO JIKA DIUPLOAD
    if ($request->hasFile('photo')) {
        \Storage::disk('public')->delete($photo->filename);
        $photo->filename = $request->photo->store('galeri', 'public');
    }

    $photo->save();

    return redirect('/dashboard')->with('success', 'Judul, foto, dan caption berhasil diperbarui!');
});

