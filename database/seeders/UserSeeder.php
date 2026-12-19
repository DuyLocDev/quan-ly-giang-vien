<?php

namespace Database\Seeders;

use App\Models\GiangVien;
use App\Models\User;
use App\Models\VaiTro;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Tạo 4 tài khoản mẫu, mật khẩu đều là 12345678
     */
    public function run(): void
    {
        $vaiTro = VaiTro::pluck('id', 'ma_vai_tro'); // ['admin' => 1, 'truong_khoa' => 2, ...]

        // Tài khoản quản trị: không gắn hồ sơ giảng viên
        User::create([
            'username' => 'admin',
            'name' => 'Quản trị viên',
            'email' => 'admin@hactech.edu.vn',
            'password' => Hash::make('12345678'),
            'vaitro_id' => $vaiTro['admin'],
        ]);

        // Tài khoản gắn với giảng viên: [tên đăng nhập, mã giảng viên, mã vai trò]
        $taiKhoans = [
            ['truongkhoa', 'GV001', 'truong_khoa'],
            ['totruong', 'GV002', 'to_truong'],
            ['giangvien', 'GV003', 'giang_vien'],
        ];

        foreach ($taiKhoans as $tk) {
            $giangVien = GiangVien::where('ma_gv', $tk[1])->first();

            User::create([
                'username' => $tk[0],
                'name' => $giangVien->ho_ten,
                'email' => $giangVien->email,
                'password' => Hash::make('12345678'),
                'vaitro_id' => $vaiTro[$tk[2]],
                'giangvien_id' => $giangVien->id,
            ]);
        }
    }
}
