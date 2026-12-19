<?php

namespace App\Policies;

use App\Models\GiangVien;
use App\Models\User;

class GiangVienPolicy
{
    /**
     * Xem danh sách: mọi tài khoản (nội dung danh sách đã lọc bằng scope hienThiCho)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Xem hồ sơ một giảng viên
     */
    public function view(User $user, GiangVien $giangVien): bool
    {
        // Quản trị viên, Trưởng khoa: xem tất cả
        if ($user->laAdmin() || $user->coVaiTro('truong_khoa')) {
            return true;
        }

        // Tổ trưởng: xem giảng viên cùng tổ với mình
        if ($user->coVaiTro('to_truong')) {
            return $user->giangVien->donvi_id === $giangVien->donvi_id;
        }

        // Giảng viên: chỉ xem hồ sơ của chính mình
        return $user->giangvien_id === $giangVien->id;
    }

    /**
     * Thêm, sửa, xóa: chỉ Quản trị viên
     */
    public function create(User $user): bool
    {
        return $user->laAdmin();
    }

    public function update(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }

    public function delete(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }

    public function restore(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }

    public function forceDelete(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }
}
