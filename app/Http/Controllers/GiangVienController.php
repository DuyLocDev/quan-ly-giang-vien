<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiangVienRequest;
use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use Illuminate\Http\Request;

class GiangVienController extends Controller
{
    /**
     * Hiển thị danh sách giảng viên, 10 người mỗi trang
     */
    public function index()
    {
        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])->orderBy('ma_gv')->paginate(10);

        return view('giangvien.index', compact('giangViens'));
    }

    /**
     * Hiển thị form thêm giảng viên
     */
    public function create()
    {
        // Lấy các khoa (đơn vị gốc) kèm các tổ con để hiển thị trong ô chọn đơn vị
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();

        return view('giangvien.create', compact('khoas', 'bangCaps'));
    }

    /**
     * Lưu giảng viên mới sau khi dữ liệu đã được StoreGiangVienRequest kiểm tra
     */
    public function store(StoreGiangVienRequest $request)
    {
        $data = $request->validated();
        $data['ma_gv'] = GiangVien::taoMaMoi();

        $giangVien = GiangVien::create($data);

        return redirect()->route('giangvien.index')
            ->with('success', 'Đã thêm giảng viên ' . $giangVien->ho_ten . ' (mã ' . $giangVien->ma_gv . ').');
    }

    /**
     * Hiển thị hồ sơ giảng viên
     * Route model binding: Laravel tự tìm GiangVien theo {giangvien} trên URL, không có thì trả về 404
     */
    public function show(GiangVien $giangvien)
    {
        $giangVien = $giangvien->load(['donVi.parent', 'bangCap']);

        return view('giangvien.show', compact('giangVien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
