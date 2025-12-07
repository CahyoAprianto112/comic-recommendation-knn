<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rekomendasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komik_id')->constrained('komik')->onDelete('cascade');
            $table->string('title');
            $table->decimal('rating', 3, 1)->nullable();
            $table->string('jenis')->nullable();
            $table->json('genre')->nullable();
            $table->integer('chapter')->nullable();
            $table->string('img')->nullable();
            $table->timestamps();
        });

        Schema::create('populer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komik_id')->constrained('komik')->onDelete('cascade');
            $table->string('title');
            $table->decimal('rating', 3, 1)->nullable();
            $table->string('jenis')->nullable();
            $table->json('genre')->nullable();
            $table->integer('chapter')->nullable();
            $table->string('img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi');
    }
};