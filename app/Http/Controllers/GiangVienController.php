<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiangVienRequest;
use App\Http\Requests\UpdateGiangVienRequest;
use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\VaiTro;

class GiangVienController extends Controller
{
    /**
     * Hiển thị danh sách giảng viên, 10 người mỗi trang và có tìm kiếm và lọc
     */
    public function index(Request $request)
    {
        /**
         * Hiển thị danh sách giảng viên có tìm kiếm và lọc
         */

        $tuKhoa = $request->input('tu_khoa');
        $maGv = $request->input('ma_gv');
        $donViId = $request->input('donvi_id');
        $bangCapId = $request->input('bangcap_id');

        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])
            // Chỉ lấy những giảng viên người đang đăng nhập được phép xem
            ->hienThiCho(auth('web')->user())
            // when(điều kiện, hàm): chỉ thêm điều kiện khi người dùng có nhập
            ->when($tuKhoa, function ($query, $tuKhoa) {
                // Nhóm 2 điều kiện OR trong một hàm để sinh ngoặc: (ho_ten LIKE ... OR email LIKE ...)
                $query->where(function ($query) use ($tuKhoa) {
                    $query->where('ho_ten', 'like', '%' . $tuKhoa . '%')
                        ->orWhere('email', 'like', '%' . $tuKhoa . '%');
                });
            })
            ->when($maGv, function ($query, $maGv) {
                $query->where('ma_gv', 'like', '%' . $maGv . '%');
            })
            ->when($donViId, function ($query, $donViId) {
                // Chọn khoa thì lấy cả giảng viên của các tổ thuộc khoa
                $dsDonVi = DonVi::where('id', $donViId)->orWhere('parent_id', $donViId)->pluck('id');
                $query->whereIn('donvi_id', $dsDonVi);
            })
            ->when($bangCapId, function ($query, $bangCapId) {
                $query->where('bangcap_id', $bangCapId);
            })
            ->orderBy('ma_gv')
            ->paginate(10)
            // Giữ lại các điều kiện trên URL khi chuyển trang
            ->withQueryString();

        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();

        return view('giangvien.index', compact('giangViens', 'khoas', 'bangCaps', 'tuKhoa', 'maGv', 'donViId', 'bangCapId'));




        //$giangViens = GiangVien::with(['donVi.parent', 'bangCap'])->orderBy('ma_gv')->paginate(10);

        // return view('giangvien.index', compact('giangViens'));
    }

    /**
     * Hiển thị form thêm giảng viên
     */
    public function create()
    {
        Gate::authorize('create', GiangVien::class);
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
        Gate::authorize('create', GiangVien::class);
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
        Gate::authorize('view', $giangvien);
        $giangVien = $giangvien->load(['donVi.parent', 'bangCap']);

        return view('giangvien.show', compact('giangVien'));
    }

    /**
     * Hiển thị form sửa giảng viên, điền sẵn dữ liệu cũ
     */
    public function edit(GiangVien $giangvien)
    {
        Gate::authorize('update', $giangvien);
        $giangVien = $giangvien->load(['donVi.parent', 'bangCap']);
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();
        $vaiTros = VaiTro::all();

        return view('giangvien.edit', compact('giangVien', 'khoas', 'bangCaps', 'vaiTros'));
    }


    /**
     * Update Cập nhật giảng viên sau khi dữ liệu đã được UpdateGiangVienRequest kiểm tra
     */
    public function update(UpdateGiangVienRequest $request, GiangVien $giangvien)
    {
        Gate::authorize('update', $giangvien);
        $giangvien->update($request->validated());

        return redirect()->route('giangvien.show', $giangvien)
            ->with('success', 'Cập nhật thông tin giảng viên thành công!');
    }

    /**
     * Remove Xóa giảng viên: không cho xóa giảng viên đã có tài khoản đăng nhập
     */
    public function destroy(GiangVien $giangvien)
    {
        Gate::authorize('delete', $giangvien);
        if ($giangvien->user()->exists()) {
            return redirect()->route('giangvien.index')
                ->with('error', 'Không thể xóa giảng viên ' . $giangvien->ho_ten . ' vì đã có tài khoản đăng nhập.');
        }

        $giangvien->delete();

        return redirect()->route('giangvien.index')
            ->with('success', 'Đã xóa giảng viên ' . $giangvien->ho_ten . '.');
    }
}
