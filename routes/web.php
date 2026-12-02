<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// واجهة الزوار وتبديل اللغة
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/lang/{lang}', [PortfolioController::class, 'switchLang'])->name('lang.switch');

// لوحة التحكم وإدارة المحتوى
Route::get('/admin', [PortfolioController::class, 'admin'])->name('portfolio.admin');
Route::post('/admin/profile', [PortfolioController::class, 'updateProfile'])->name('profile.update');
Route::post('/admin/projects', [PortfolioController::class, 'storeProject'])->name('projects.store');
Route::delete('/admin/projects/{id}', [PortfolioController::class, 'destroyProject'])->name('projects.destroy');
Route::get('/admin/projects/{id}/edit', [PortfolioController::class, 'editProject'])->name('projects.edit');
Route::put('/admin/projects/{id}', [PortfolioController::class, 'updateProject'])->name('projects.update');
Route::get('/login', [PortfolioController::class, 'showLogin'])->name('portfolio.login');
Route::post('/login', [PortfolioController::class, 'login'])->name('portfolio.login.post');
