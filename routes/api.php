<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\EvidenceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/**
 * Public routes
 * Anyone can view products, certifications, and evidence.
 */
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::get('/certifications', [CertificationController::class, 'index']);
Route::get('/certifications/{certification}', [CertificationController::class, 'show']);

Route::get('/evidence', [EvidenceController::class, 'index']);
Route::get('/evidence/{evidence}', [EvidenceController::class, 'show']);

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        abort(401, 'Invalid credentials');
    }

    return response()->json([
        'token' => $user->createToken('api')->plainTextToken,
        'role' => $user->role,
    ]);
});

/**
 * Authenticated routes
 * Only authenticated users can create/update/delete resources.
 */
Route::middleware('auth:sanctum')->group(function () {

    // Products (admin-only for create/update)
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);

    // Certifications (certifiers/admin)
    Route::post('/certifications', [CertificationController::class, 'store']);
    Route::put('/certifications/{certification}', [CertificationController::class, 'update']);
    Route::delete('/certifications/{certification}', [CertificationController::class, 'destroy']);

    // Evidence (certifiers/admin)
    Route::post('/evidence', [EvidenceController::class, 'store']);
    Route::delete('/evidence/{evidence}', [EvidenceController::class, 'destroy']);
});