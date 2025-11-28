use App\Http\Controllers\DashboardController;

Route::get('/photos', [DashboardController::class, 'index']);          // Get semua foto
Route::post('/photos', [DashboardController::class, 'store']);         // Upload foto
Route::delete('/photos/{id}', [DashboardController::class, 'destroy']); // Hapus foto
Route::get('/photos/{id}', [DashboardController::class, 'show']);      // Lihat detail foto
