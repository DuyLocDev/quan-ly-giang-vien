<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class GiangVien extends Model
{
    use HasFactory;

    protected $table = 'giangvien';

    protected $fillable = ['ma_gv', 'ho_ten', 'email', 'so_dien_thoai', 'donvi_id', 'bangcap_id'];

    // Mỗi giảng viên thuộc một đơn vị (tổ chuyên môn hoặc khoa)
    public function donVi(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'donvi_id');
    }

    // Mỗi giảng viên có một bằng cấp cao nhất (có thể chưa cập nhật)
    public function bangCap(): BelongsTo
    {
        return $this->belongsTo(BangCap::class, 'bangcap_id');
    }

    // Mỗi giảng viên có tối đa một tài khoản đăng nhập
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'giangvien_id');
    }

    // Sinh mã giảng viên tiếp theo: mã lớn nhất GV020 -> GV021
    public static function taoMaMoi(): string
    {
        $maLonNhat = static::orderByDesc('ma_gv')->value('ma_gv');
        $soTiepTheo = $maLonNhat ? (int) substr($maLonNhat, 2) + 1 : 1;

        return sprintf('GV%03d', $soTiepTheo);
    }
    /**
     * Scope lọc danh sách theo quyền xem của tài khoản, dùng: GiangVien::hienThiCho($user)
     * - Quản trị viên, Trưởng khoa: xem tất cả
     * - Tổ trưởng chuyên môn: xem giảng viên cùng tổ
     * - Giảng viên: chỉ xem bản thân
     */
    public function scopeHienThiCho(Builder $query, User $user): void
    {
        if ($user->coVaiTro('admin') || $user->coVaiTro('truong_khoa')) {
            return;
        }

        if ($user->coVaiTro('to_truong')) {
            $query->where('donvi_id', $user->giangVien->donvi_id);

            return;
        }

        $query->where('id', $user->giangvien_id);
    }
}
