<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('komik_id')->constrained('komik')->onDelete('cascade');
            $table->timestamps();

            // Pastikan satu user tidak bisa bookmark komik yang sama lebih dari sekali
            $table->unique(['user_id', 'komik_id']);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};