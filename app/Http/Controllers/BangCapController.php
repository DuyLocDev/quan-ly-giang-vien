<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBangCapRequest;
use App\Http\Requests\UpdateBangCapRequest;
use App\Models\BangCap;

class BangCapController extends Controller
{
    /**
     * Danh sách bằng cấp kèm số giảng viên của mỗi bằng cấp
     */
    public function index()
    {
        $bangCaps = BangCap::withCount('giangViens')->orderBy('id')->get();

        return view('bangcap.index', compact('bangCaps'));
    }

    /**
     * Form thêm bằng cấp
     */
    public function create()
    {
        return view('bangcap.create');
    }

    /**
     * Lưu bằng cấp mới
     */
    public function store(StoreBangCapRequest $request)
    {
        BangCap::create($request->validated());

        return redirect()->route('bangcap.index')->with('success', 'Thêm bằng cấp thành công!');
    }

    /**
     * Form sửa bằng cấp
     */
    public function edit(BangCap $bangcap)
    {
        return view('bangcap.edit', ['bangCap' => $bangcap]);
    }

    /**
     * Cập nhật bằng cấp
     */
    public function update(UpdateBangCapRequest $request, BangCap $bangcap)
    {
        $bangcap->update($request->validated());

        return redirect()->route('bangcap.index')->with('success', 'Cập nhật bằng cấp thành công!');
    }

    /**
     * Xóa bằng cấp: không cho xóa bằng cấp đang được giảng viên sử dụng
     */
    public function destroy(BangCap $bangcap)
    {
        if ($bangcap->giangViens()->exists()) {
            return redirect()->route('bangcap.index')
                ->with('error', 'Không thể xóa bằng cấp "' . $bangcap->ten_bang_cap . '" vì đang có giảng viên sử dụng.');
        }

        $bangcap->delete();

        return redirect()->route('bangcap.index')->with('success', 'Đã xóa bằng cấp "' . $bangcap->ten_bang_cap . '".');
    }
}
