<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('thanh_toans', function (Blueprint $table) {
            $table->decimal('gia_dich_vu', 15, 2)->default(0)->after('id');
            $table->decimal('chi_phi_phat_sinh', 15, 2)->default(0)->after('gia_dich_vu');
            $table->decimal('tong_tien', 15, 2)->default(0)->after('chi_phi_phat_sinh');
            $table->string('trang_thai', 50)->default('unpaid')->after('tong_tien');
            $table->unsignedBigInteger('lich_hen_id')->nullable()->after('trang_thai');
        });

        Schema::table('lich_hens', function (Blueprint $table) {
            $table->decimal('tong_tien', 15, 2)->default(0)->after('nhan_vien_id');
            $table->string('trang_thai_thanh_toan', 50)->default('unpaid')->after('tong_tien');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('thanh_toans', function (Blueprint $table) {
            $table->dropColumn(['gia_dich_vu', 'chi_phi_phat_sinh', 'tong_tien', 'trang_thai', 'lich_hen_id']);
        });

        Schema::table('lich_hens', function (Blueprint $table) {
            $table->dropColumn(['tong_tien', 'trang_thai_thanh_toan']);
        });
    }
};
