<?php

use App\Http\Controllers\ProfileController;

// 名前付きルートの定義
Route::get('/profile', [ProfileController::class, 'index'])->name('profiles.index');
