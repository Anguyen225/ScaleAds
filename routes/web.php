<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController;

Route::controller(ReviewController::class)->group(function () {
    Route::get('/', 'index')->name('index');         // Đã sửa tên route thành 'home' để khớp với Navbar
    Route::get('/catalog', 'catalog')->name('catalog');       // Thêm route Danh sách Review
    Route::get('/leaderboard', 'leaderboard')->name('leaderboard'); // Thêm route Bảng xếp hạng
    Route::get('/about', 'about')->name('about');           // Route Về chúng tôi
    Route::get('/contact', 'contact')->name('contact');     // Thêm route Liên hệ
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';