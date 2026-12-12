<?php

namespace App\Http\Controllers;

use App\Models\GiangVien;

class PageController extends Controller
{
    // Hiển thị trang giới thiệu: truyền dữ liệu bằng mảng
    public function about()
    {
        return view('about', [
            'monHoc' => 'MH31 - Xây dựng website bằng phần mềm mã nguồn mở',
            'donVi' => 'Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội',
            'congNghe' => ['PHP 8.2', 'Laravel 12', 'MySQL', 'Bootstrap 5', 'Git/GitHub'],
        ]);
    }

    // Hiển thị danh sách giảng viên lấy từ cơ sở dữ liệu
    // public function danhSachGiangVien()
    // {
    //     // with(): nạp sẵn đơn vị (kèm đơn vị cha) và bằng cấp của tất cả giảng viên
    //     $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])->orderBy('ma_gv')->get();

    //     return view('pages.giang-vien', compact('giangViens'));
    // }

}
