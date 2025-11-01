<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AlumniController;
use App\Http\Controllers\Api\RiwayatPekerjaanController;
use App\Http\Controllers\Api\PrestasiAlumniController;
use App\Http\Controllers\Api\JejakStudiController;

/*
|--------------------------------------------------------------------------
| Public Routes (Authentication)
|--------------------------------------------------------------------------
*/
Route::get('/hello', fn() => response()->json(['message' => 'Hai, ini API pertamamu di Laravel 🎉']));
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return response()->json(['message' => 'Koneksi ke database berhasil ✅']);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Requires Sanctum Token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Akses detail user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // 🔹 LOGOUT (Sekarang dilindungi)
    Route::post('/logout', [AuthController::class, 'logout']);

    // 🔹 ALUMNI CRUD (Semua operasi dilindungi, kecuali READ/Search yang kita biarkan di luar group)
    Route::prefix('alumni')->group(function () {
        // GET index dan search dibiarkan di luar group jika ingin publik
        Route::post('/', [AlumniController::class, 'store']);
        Route::put('/{id}', [AlumniController::class, 'update']);
        Route::delete('/{id}', [AlumniController::class, 'destroy']);

        // 🔸 Riwayat Pekerjaan (nested, semua dilindungi)
        Route::get('/{alumni_id}/riwayat', [RiwayatPekerjaanController::class, 'index']);
        Route::post('/{alumni_id}/riwayat', [RiwayatPekerjaanController::class, 'store']);

        // 🔸 Jejak Studi (nested, semua dilindungi)
        Route::get('/{alumni_id}/jejak-studi', [JejakStudiController::class, 'index']);
        Route::post('/{alumni_id}/jejak-studi', [JejakStudiController::class, 'store']);
    });

    // 🔹 RIWAYAT PEKERJAAN (update/delete dilindungi)
    Route::put('/riwayat/{id}', [RiwayatPekerjaanController::class, 'update']);
    Route::delete('/riwayat/{id}', [RiwayatPekerjaanController::class, 'destroy']);

    // 🔹 PRESTASI ALUMNI (CRUD dilindungi)
    Route::prefix('prestasi')->group(function () {
        Route::get('/', [PrestasiAlumniController::class, 'index']);
        Route::post('/', [PrestasiAlumniController::class, 'store']);
        Route::get('/{id}', [PrestasiAlumniController::class, 'show']);
        Route::put('/{id}', [PrestasiAlumniController::class, 'update']);
        Route::delete('/{id}', [PrestasiAlumniController::class, 'destroy']);
    });

    // 🔹 JEJAK STUDI (update/delete dilindungi)
    Route::put('/jejak-studi/{id}', [JejakStudiController::class, 'update']);
    Route::delete('/jejak-studi/{id}', [JejakStudiController::class, 'destroy']);
});

// Pindahkan GET/Search yang bersifat publik ke luar group
Route::get('/alumni', [AlumniController::class, 'index']);
Route::get('/alumni/search', [AlumniController::class, 'search']);
Route::get('/alumni/{id}', [AlumniController::class, 'show']);