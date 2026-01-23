<?php

use App\Http\Controllers\Api\TotalEntryController;
use Mews\Captcha\Facades\Captcha;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilingUnitEntry;
use App\Http\Controllers\TrendController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home', ['title' => 'Welcome to Dashboard']);
})->middleware('role:admin');

// AUTHENTICATION
// ====================================================================
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// ====================================================================

// DASBOARD PROFILING UNIT ENTRY
// ====================================================================
Route::get('/profiling', [ProfilingUnitEntry::class, 'index'])->middleware('role:admin')->name('profiling');
Route::get('/profiling/view', [ProfilingUnitEntry::class, 'view'])->middleware('role:admin')->name('viewProfiling');
// ====================================================================

// DASBOARD PROFILING UNIT ENTRY
// ====================================================================
Route::get('/trend', [TrendController::class, 'index'])->middleware('role:admin')->name('trend');
// ====================================================================

// ---------- CAPTCHA ----------
Route::get('/reload-captcha', function () {
    return response()->json([
        'captcha' => Captcha::img()
    ]);
});