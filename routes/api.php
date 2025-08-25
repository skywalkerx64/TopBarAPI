<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\TrackingController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('links', [LinkController::class, 'index'])->name('links.index');
Route::get('links/{link}', [LinkController::class, 'show'])->name('links.show');
Route::get('links/url/{url}', [LinkController::class, 'showByUrl'])->name('links.show-by-url');
Route::put('links/{link}', [LinkController::class, 'update'])->name('links.update');
Route::post('track/link/{id}', [TrackingController::class, 'track'])->name('links.track');
Route::get('links/{link}/stats', [LinkController::class, 'stats'])->name('links.stats');
Route::get('links/tracks/{link}', [LinkController::class, 'tracks'])->name('links.tracks');
