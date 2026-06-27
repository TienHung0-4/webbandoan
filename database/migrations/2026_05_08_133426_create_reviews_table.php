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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_san_pham');
            $table->unsignedBigInteger('id_user');
            $table->tinyInteger('rating')->unsigned(); // 1-5 stars
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->foreign('id_san_pham')->references('id_san_pham')->on('san_pham')->onDelete('cascade');
            $table->foreign('id_user')->references('id_tai_khoan')->on('tai_khoan')->onDelete('cascade');
            $table->unique(['id_san_pham', 'id_user']); // One review per user per product
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
