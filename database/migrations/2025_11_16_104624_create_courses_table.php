<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            // Guru pemilik materi
            $table->foreignId('guru_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('title');
            $table->text('description')->nullable();

            // Nanti bisa dipakai untuk materi eksklusif
            $table->boolean('is_premium')->default(false);

            // Optional: kalau abang mau simpan thumbnail atau link konten
            $table->string('thumbnail_path')->nullable();
            $table->string('content_url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
