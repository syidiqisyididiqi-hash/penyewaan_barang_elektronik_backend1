<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalItemController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route di sini otomatis punya prefix /api
|--------------------------------------------------------------------------
*/

// ==========================
// PUBLIC ROUTES (TANPA LOGIN)
// ==========================

// Auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// 🔥 GOOGLE LOGIN (TAMBAHAN WAJIB)
Route::post('/google-login', [AuthController::class, 'googleLogin']);

// Public items (index + show) - accessible without authentication
Route::get('/items', [ItemController::class, 'index']);
Route::get('/items/{id}', [ItemController::class, 'show']);

// ==========================
// PROTECTED ROUTES (LOGIN)
// ==========================
Route::middleware('auth:sanctum')->group(function () {

    // Profile user login
    Route::get('/profile', function (Request $request) {
        return response()->json([
            'data' => $request->user()
        ]);
    });

    Route::get('/riwayat', [RentalController::class, 'riwayat']);

    // User management (admin)
    Route::apiResource('users', UserController::class);

    // Master data
    Route::apiResource('categories', CategoryController::class);

    // Items: index/show are public (defined above). Protect only create/update/delete here.
    Route::post('/items', [ItemController::class, 'store']);
    Route::match(['put', 'patch'], '/items/{id}', [ItemController::class, 'update']);
    Route::delete('/items/{id}', [ItemController::class, 'destroy']);

    // Transaction
    Route::apiResource('rentals', RentalController::class);
    Route::apiResource('rental_items', RentalItemController::class);
});
