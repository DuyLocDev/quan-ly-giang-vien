<?php

use App\Http\Controllers\GiangVienController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Models\GiangVien;
use App\Http\Controllers\BangCapController;
use Illuminate\Support\Facades\Route;

// Trang tổng quan và trang giới thiệu do controller xử lý
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');

//Route::get('/danh-sach-giang-vien', [PageController::class, 'danhSachGiangVien'])->name('giangvien.mau');
// 7 route CRUD cho giảng viên, URL dạng /giang-vien, /giang-vien/{giangvien}, ...
// parameters(): đổi tên tham số thành {giangvien}; names(): đặt tên route giangvien.index, giangvien.create, ...
Route::resource('giang-vien', GiangVienController::class)
    ->parameters(['giang-vien' => 'giangvien'])
    ->names('giangvien');

// CRUD bằng cấp (danh mục), không dùng trang chi tiết
Route::resource('bang-cap', BangCapController::class)
    ->parameters(['bang-cap' => 'bangcap'])
    ->names('bangcap')
    ->except(['show']);
