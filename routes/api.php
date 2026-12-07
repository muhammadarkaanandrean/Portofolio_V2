<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Portofolio Publik
|--------------------------------------------------------------------------
| Semua rute di file ini otomatis berprefix "/api" dan memakai middleware
| "api" (stateless, tanpa session dan CSRF).
|
| Contoh URL lengkap:
|   http://127.0.0.1:8000/api/portfolio/profile
|   http://127.0.0.1:8000/api/portfolio/projects
|--------------------------------------------------------------------------
*/

// Endpoint READ-ONLY (GET) yang bisa diakses siapa saja tanpa login.
Route::prefix('portfolio')->name('portfolio.')->group(function () {
    Route::get('/profile', [PortfolioController::class, 'profile'])->name('profile');
    Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
    Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail'])->name('projectDetail');
    Route::get('/experiences', [PortfolioController::class, 'experiences'])->name('experiences');
    Route::get('/certificates', [PortfolioController::class, 'certificates'])->name('certificates');
});
