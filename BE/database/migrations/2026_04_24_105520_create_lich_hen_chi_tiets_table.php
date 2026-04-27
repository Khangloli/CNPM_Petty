<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lich_hen_chi_tiets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lich_hen_id')->constrained('lich_hens')->onDelete('cascade');
            $table->unsignedBigInteger('item_id');
            $table->string('type'); // 'service' or 'medicine'
            $table->string('name');
            $table->decimal('price', 15, 2);
            $table->integer('quantity')->default(1);
            $table->decimal('total', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_hen_chi_tiets');
    }
};
