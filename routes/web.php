<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'show'])->name('profile');
Route::get('/profile/edit', [PortfolioController::class, 'editProfile'])->name('profile.edit');
Route::patch('/profile', [PortfolioController::class, 'updateProfile'])->name('profile.update');
Route::get('/projects/create', [PortfolioController::class, 'createProject'])->name('projects.create');
Route::post('/projects', [PortfolioController::class, 'storeProject'])->name('projects.store');
Route::get('/projects/{id}/edit', [PortfolioController::class, 'editProject'])->whereNumber('id')->name('projects.edit');
Route::patch('/projects/{id}', [PortfolioController::class, 'updateProject'])->whereNumber('id')->name('projects.update');
Route::delete('/projects/{id}', [PortfolioController::class, 'deleteProject'])->whereNumber('id')->name('projects.delete');
