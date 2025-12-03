<?php 
// database/migrations/2025_12_02_123456_create_slides_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSlidesTable extends Migration
{
    public function up()
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id();  // Primary key
            $table->foreignId('material_id')  // Foreign key ke tabel materials
                ->constrained('materials')    // Menghubungkan dengan tabel materials
                ->onDelete('cascade');       // Jika material dihapus, slides juga dihapus
            $table->string('title');         // Judul slide
            $table->text('content');         // Konten slide
            $table->timestamps();            // Created at dan updated at
        });
    }

    public function down()
    {
        Schema::dropIfExists('slides');  // Menyusun kembali tabel slides jika migrasi di-revert
    }
}
