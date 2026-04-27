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
        Schema::table('lich_hens', function (Blueprint $table) {
            $table->string('ten_khach_hang')->nullable()->after('id');
            $table->string('sdt_lien_he')->nullable()->after('ten_khach_hang');
            $table->string('ten_thu_cung')->nullable()->after('sdt_lien_he');
            $table->foreignId('khach_hang_id')->nullable()->change();
            $table->foreignId('thu_cung_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lich_hens', function (Blueprint $table) {
            $table->dropColumn(['ten_khach_hang', 'sdt_lien_he', 'ten_thu_cung']);
            $table->foreignId('khach_hang_id')->nullable(false)->change();
            $table->foreignId('thu_cung_id')->nullable(false)->change();
        });
    }
};
