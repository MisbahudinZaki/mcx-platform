<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OBNController;
use App\Http\Controllers\BUController;
use App\Http\Controllers\TSCController;
use App\Http\Controllers\KLNBDController;
use App\Http\Controllers\KLNTMController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'obn'    => redirect()->route('obn.dashboard'),
            'bu'     => redirect()->route('bu.dashboard'),
            'tsc'    => redirect()->route('tsc.dashboard'),
            'kln-bd' => redirect()->route('kln-bd.dashboard'),
            'kln-tm' => redirect()->route('kln-tm.dashboard'),
            default  => redirect()->route('login'),
        };
    }

    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:obn'])->prefix('obn')->name('obn.')->group(function () {
    Route::get('/dashboard', [OBNController::class, 'dashboard'])->name('dashboard');
    Route::get('/pending-distribute', [OBNController::class, 'pending'])->name('pending');
    Route::get('/lead-generator', [OBNController::class, 'lead'])->name('lead');
    Route::get('/tracker', [OBNController::class, 'tracker'])->name('tracker');
});

Route::middleware(['auth', 'role:bu'])->prefix('bu')->name('bu.')->group(function () {
    Route::get('/dashboard', [BUController::class, 'dashboard'])->name('dashboard');
    Route::get('/pending-distribute', [BUController::class, 'pending'])->name('pending');
    Route::get('/tracker', [BUController::class, 'tracker'])->name('tracker');
});

Route::middleware(['auth', 'role:tsc'])->prefix('tsc')->name('tsc.')->group(function () {
    Route::get('/dashboard', [TSCController::class, 'dashboard'])->name('dashboard');
    Route::get('/tracker', [TSCController::class, 'tracker'])->name('tracker');
});

Route::middleware(['auth', 'role:kln-bd'])->prefix('kln-bd')->name('kln-bd.')->group(function () {
    Route::get('/dashboard', [KLNBDController::class, 'dashboard'])->name('dashboard');
    Route::get('/tracker', [KLNBDController::class, 'tracker'])->name('tracker');
});

Route::middleware(['auth', 'role:kln-tm'])->prefix('kln-tm')->name('kln-tm.')->group(function () {
    Route::get('/dashboard', [KLNTMController::class, 'dashboard'])->name('dashboard');
    Route::get('/tracker', [KLNTMController::class, 'tracker'])->name('tracker');
});