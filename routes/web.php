<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;

// ======================
// Landing Page
// ======================
Route::get('/', function () {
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

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::post('/dashboard/upload', [DashboardController::class, 'store']);

Route::delete('/dashboard/delete/{id}', [DashboardController::class, 'destroy']);

Route::get('/logout', [AuthController::class, 'logout']);

// Form edit caption
Route::get('/dashboard/edit/{id}', function($id) {
    if (!session('is_admin')) return redirect('/login')->with('error', 'Silakan login dulu.');

    $photo = \App\Models\Photo::findOrFail($id);
    return view('edit_photo', compact('photo'));
});

// Proses update caption
Route::post('/dashboard/edit/{id}', function(\Illuminate\Http\Request $request, $id) {
    if (!session('is_admin')) return redirect('/login')->with('error', 'Silakan login dulu.');

    $request->validate([
        'caption' => 'required|string|max:255'
    ]);

    $photo = \App\Models\Photo::findOrFail($id);
    $photo->update(['caption' => $request->caption]);

    if ($request->hasFile('photo')) {
        \Storage::disk('public')->delete($photo->filename);
        $photo->filename = $request->photo->store('galeri', 'public');
    }
    
    $photo->save();

    return redirect('/dashboard')->with('success', 'Caption berhasil diupdate!');
});
