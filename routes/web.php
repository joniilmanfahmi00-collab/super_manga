<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/manga/{manga:slug}', [MangaController::class, 'show'])->name('manga.show');
Route::get('/manga/{manga:slug}/{chapter:slug}', [MangaController::class, 'read'])->name('manga.read');

Route::get('/collection', [MangaController::class, 'collection'])->name('collection');
Route::get('/bookmark', [MangaController::class, 'bookmark'])->name('bookmark');
Route::get('/search', [MangaController::class, 'search'])->name('search');