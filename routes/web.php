<?php

use App\Http\Controllers\Admin\QuestionAdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LiveController;
use App\Http\Controllers\PlayController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RankController;
use App\Http\Controllers\WorksheetController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

require __DIR__.'/account.php';

Route::get('/', [HomeController::class, 'welcome'])->name('home');

// Live games: anyone with the PIN can join, even without an account.
Route::get('/live', [LiveController::class, 'join'])->name('live.join');
Route::post('/live', [LiveController::class, 'enter'])->name('live.enter')->middleware('throttle:20,1');
Route::get('/live/{liveGame}/play', [LiveController::class, 'play'])->name('live.play');
Route::get('/live/{liveGame}/state', [LiveController::class, 'state'])->name('live.state')->middleware('throttle:200,1');
Route::post('/live/{liveGame}/answer', [LiveController::class, 'answer'])->name('live.answer')->middleware('throttle:60,1');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::get('/play', [PlayController::class, 'index'])->name('play.index');
    Route::get('/play/{subject}', [PlayController::class, 'subject'])->name('play.subject');
    Route::post('/play', [PlayController::class, 'start'])->name('play.start')->middleware('throttle:30,1');
    Route::post('/play/weekly/{subject}', [PlayController::class, 'weekly'])->name('play.weekly')->middleware('throttle:30,1');
    Route::get('/game/{attempt:code}', [PlayController::class, 'show'])->name('play.show');
    Route::post('/game/{attempt:code}/answer', [PlayController::class, 'answer'])->name('play.answer')->middleware('throttle:120,1');
    Route::post('/game/{attempt:code}/finish', [PlayController::class, 'finish'])->name('play.finish');
    Route::get('/game/{attempt:code}/result', [PlayController::class, 'result'])->name('play.result');
    Route::get('/duel/{attempt:code}', [PlayController::class, 'duel'])->name('play.duel');
    Route::post('/duel/{attempt:code}', [PlayController::class, 'acceptDuel'])->name('play.duel.accept')->middleware('throttle:30,1');

    Route::get('/ranks', [RankController::class, 'index'])->name('ranks');
    Route::get('/winners', [RankController::class, 'winners'])->name('winners');

    Route::get('/live/new', [LiveController::class, 'create'])->name('live.create');
    Route::post('/live/new', [LiveController::class, 'store'])->name('live.store')->middleware('throttle:20,1');
    Route::get('/live/{liveGame}/host', [LiveController::class, 'host'])->name('live.host');
    Route::post('/live/{liveGame}/next', [LiveController::class, 'next'])->name('live.next');

    Route::get('/worksheets', [WorksheetController::class, 'index'])->name('worksheets.index');
    Route::get('/worksheets/print', [WorksheetController::class, 'show'])->name('worksheets.show');

    Route::get('/friends', [ProfileController::class, 'friends'])->name('friends');
    Route::get('/u/{user}', [ProfileController::class, 'show'])->name('profiles.show');
    Route::post('/u/{user}/follow', [ProfileController::class, 'follow'])->name('profiles.follow')->middleware('throttle:30,1');

    Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->controller(QuestionAdminController::class)->group(function () {
        Route::get('/questions', 'index')->name('questions.index');
        Route::post('/questions', 'store')->name('questions.store');
        Route::post('/questions/import', 'import')->name('questions.import');
        Route::get('/questions/{question}/edit', 'edit')->name('questions.edit');
        Route::put('/questions/{question}', 'update')->name('questions.update');
        Route::delete('/questions/{question}', 'destroy')->name('questions.destroy');
    });
});
