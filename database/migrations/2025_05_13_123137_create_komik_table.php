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
        Schema::create('komik', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->json('author'); // array
            $table->json('artist')->nullable();
            $table->decimal('rating', 3, 1)->nullable(); // misal 8.6
            $table->string('jenis')->nullable(); // Manhua, Manga, dll
            $table->unsignedBigInteger('penanda_buku')->default(0);
            $table->json('genre')->nullable(); // array
            $table->integer('peringkat')->nullable();
            $table->integer('chapter')->nullable();
            $table->string('pengunjung')->nullable(); // string karena "33.6m"
            $table->string('img')->nullable(); // url image
            $table->string('url')->nullable(); // detail URL
            $table->text('sinopsis')->nullable();
            $table->string('slug');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komik');
    }
};