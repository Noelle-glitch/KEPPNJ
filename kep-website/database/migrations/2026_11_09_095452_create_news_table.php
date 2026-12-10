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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');                  // Contoh: "Warta PNJ"
            $table->string('edition');                // Contoh: "Edition January - March 2023"
            $table->string('year');                   // Contoh: "2023"
            $table->string('cover_image')->nullable(); // Simpan path gambar sampul Warta
            $table->string('file_path')->nullable();   // Simpan path PDF kalau upload file
            $table->text('external_link')->nullable(); // Simpan link external kalau cuma nempel link
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};