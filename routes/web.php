<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SummonerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/', [SummonerController::class, 'showForm'])->name('summoner.form');
    Route::post('/summoner', [SummonerController::class, 'handleForm'])->name('summoner.lookup');
    Route::post('/summonerMatch', [SummonerController::class, 'handleForm2'])->name('summoner.match');
});

Route::get('/summoner/match-history/{puuid}', [SummonerController::class, 'getMatchHistory'])->name('summoner.match_history');
Route::get('/match/{matchId}', [SummonerController::class, 'getMatchDetails'])->name('match.details');
Route::post('/match/analyze', [SummonerController::class, 'analyzeMatch'])->name('match.analyze');




require __DIR__.'/auth.php';
