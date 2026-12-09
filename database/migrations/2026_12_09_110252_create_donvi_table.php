<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo bảng donvi (khoa, tổ chuyên môn)
     */
    public function up(): void
    {
        Schema::create('donvi', function (Blueprint $table) {
            $table->id();
            $table->string('ten_don_vi', 150);
            // Đơn vị cha: tổ chuyên môn trỏ tới khoa; khoa có parent_id = NULL
            $table->foreignId('parent_id')->nullable()->constrained('donvi')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Xóa bảng donvi khi rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('donvi');
    }
};
