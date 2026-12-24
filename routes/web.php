<?php

use App\Http\Controllers\FamilyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FamilyController::class, 'index'])->name('home');
Route::middleware('guest')->group(function () {
    Route::post('/register', [FamilyController::class, 'register'])->middleware('throttle:6,1')->name('register');
    Route::post('/login', [FamilyController::class, 'login'])->middleware('throttle:6,1')->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [FamilyController::class, 'logout'])->name('logout');
    Route::post('/children', [FamilyController::class, 'storeChild'])->name('children.store');
    Route::post('/children/select', [FamilyController::class, 'selectChild'])->name('children.select');
    Route::post('/parent-questions', [FamilyController::class, 'storeParentQuestion'])->name('parent-questions.store');
    Route::get('/quran-sources/catalog', [FamilyController::class, 'quranSourceCatalog'])
        ->name('quran-sources.catalog');
    Route::post('/quran-sources', [FamilyController::class, 'storeQuranSource'])->name('quran-sources.store');
    Route::post('/quran-sources/{submission}/review', [FamilyController::class, 'reviewQuranSource'])
        ->whereNumber('submission')
        ->name('quran-sources.review');
    Route::get('/challenges/{subject}/{topic}/{level}', [FamilyController::class, 'startChallenge'])
        ->whereNumber('level')
        ->name('challenges.start');
    Route::post('/challenges/{subject}/{topic}/{level}/complete', [FamilyController::class, 'completeChallenge'])
        ->whereNumber('level')
        ->name('challenges.complete');
});
