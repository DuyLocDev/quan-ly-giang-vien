<?php

namespace App\Http\Controllers;

use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;

class HomeController extends Controller
{
    // Hiển thị trang Tổng quan với số liệu lấy từ cơ sở dữ liệu
    public function index()
    {
        $thongKe = [
            'Tổng số giảng viên' => GiangVien::count(),
            'Tổ chuyên môn' => DonVi::whereNotNull('parent_id')->count(),
            'Giảng viên có bằng sau đại học' => GiangVien::whereHas('bangCap', function ($query) {
                $query->whereIn('ten_bang_cap', ['Thạc sĩ', 'Tiến sĩ']);
            })->count(),
        ];

        // Số giảng viên theo từng tổ và theo từng bằng cấp
        $theoTo = DonVi::whereNotNull('parent_id')->withCount('giangViens')->get();
        $theoBangCap = BangCap::withCount('giangViens')->get();

        return view('home', compact('thongKe', 'theoTo', 'theoBangCap'));
    }
}
