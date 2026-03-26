<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');
Route::get('/matches/create', [MatchController::class, 'create'])->name('matches.create');
Route::post('/matches', [MatchController::class, 'store'])->name('matches.store');
Route::delete('/matches/{match}', [MatchController::class, 'destroy'])->name('matches.destroy');
Route::get('/matches/{match}', [MatchController::class, 'show'])->name('matches.show');

Route::get('/predictions', [PredictionController::class, 'index'])->name('predictions.index');
Route::get('/predictions/compare', [PredictionController::class, 'compare'])->name('predictions.compare');
Route::post('/predictions/{prediction}/toggle-selection', [PredictionController::class, 'toggleSelection'])->name('predictions.toggle-selection');

Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');
