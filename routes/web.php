
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BangCapController;
use App\Http\Controllers\GiangVienController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Chỉ khách (chưa đăng nhập) mới vào được các trang đăng nhập, đăng ký, quên mật khẩu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/quen-mat-khau', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/quen-mat-khau', [AuthController::class, 'verifyForgot'])->name('password.verify');
    Route::get('/dat-lai-mat-khau', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/dat-lai-mat-khau', [AuthController::class, 'reset'])->name('password.update');
});

// Mọi chức năng còn lại phải đăng nhập mới dùng được
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');

    Route::resource('giang-vien', GiangVienController::class)
        ->parameters(['giang-vien' => 'giangvien'])
        ->names('giangvien');
    // Danh mục bằng cấp: chỉ tài khoản có quyền quan-tri (admin)
    Route::resource('bang-cap', BangCapController::class)
        ->parameters(['bang-cap' => 'bangcap'])
        ->names('bangcap')
        ->except(['show'])
        ->middleware('can:quan-tri');
});
