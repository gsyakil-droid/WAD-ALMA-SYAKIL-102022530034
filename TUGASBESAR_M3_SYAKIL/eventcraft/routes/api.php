<?php

use App\Http\Controllers\Api\PesertaApiController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - EventCraft (Sistem Pengelolaan Event & Workshop)
| Modul D: Pengelolaan Peserta & Biodata (Tahap 1: API Tanpa Login)
|--------------------------------------------------------------------------
| 1. GET    /api/peserta       -> index()   (Menampilkan semua data)
| 2. GET    /api/peserta/{id}  -> show()    (Menampilkan detail 1 data)
| 3. POST   /api/peserta       -> store()   (Menambah data baru)
| 4. PUT    /api/peserta/{id}  -> update()  (Mengubah data)
| 5. DELETE /api/peserta/{id}  -> destroy() (Menghapus data)
|--------------------------------------------------------------------------
*/

Route::prefix('peserta')->group(function () {
    Route::get('/', [PesertaApiController::class, 'index']);
    Route::get('/{id}', [PesertaApiController::class, 'show']);
    Route::post('/', [PesertaApiController::class, 'store']);
    Route::put('/{id}', [PesertaApiController::class, 'update']);
    Route::delete('/{id}', [PesertaApiController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'apiUser']);
