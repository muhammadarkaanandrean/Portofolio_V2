<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Portofolio Publik
|--------------------------------------------------------------------------
| Semua rute di file ini otomatis berprefix "/api" dan memakai middleware
| "api" (stateless, tanpa session dan CSRF).
|--------------------------------------------------------------------------
*/

Route::prefix('portfolio')->name('portfolio.')->group(function () {

    // --- 1. Endpoint publik READ-ONLY (GET) ---
    Route::get('/profile', [PortfolioController::class, 'profile'])->name('profile');
    Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
    Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail'])->name('projectDetail');
    Route::get('/experiences', [PortfolioController::class, 'experiences'])->name('experiences');
    Route::get('/certificates', [PortfolioController::class, 'certificates'])->name('certificates');

    // --- 2. Endpoint publik MUTASI (POST) ---
    // throttle:5,1 = maksimal 5 request per 1 menit per IP. Kelebihannya dibalas HTTP 429.
    Route::post('/messages', [PortfolioController::class, 'storeMessage'])
        ->middleware('throttle:5,1')
        ->name('messages.store');
});
