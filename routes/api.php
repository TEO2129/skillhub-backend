<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FormationController;
use Illuminate\Support\Facades\Route;

// ─── Test API ─────────────────────────────────────────────────────────────────
Route::get('/test', function () {
    return response()->json(['message' => 'API SkillHub OK']);
});

// ─── Authentification ─────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/logout',   [AuthController::class, 'logout']);
Route::get('/profile',   [AuthController::class, 'profile']);

// ─── Formations (publiques) ───────────────────────────────────────────────────
Route::get('/formations', [FormationController::class, 'index']);

// ─── Routes protégées (JWT requis) ────────────────────────────────────────────
Route::middleware('auth:api')->group(function () {

    // Formations
    Route::get('/mes-formations',        [FormationController::class, 'mesFormations']);
    Route::post('/formations',           [FormationController::class, 'store']);
    Route::put('/formations/{id}',       [FormationController::class, 'update']);
    Route::delete('/formations/{id}',    [FormationController::class, 'destroy']);
});

// ─── Preflight CORS ───────────────────────────────────────────────────────────
Route::options('/{any}', function () {
    return response('', 200);
})->where('any', '.*');