<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToCoursesTable extends Migration
{
    public function up()
    {
        Schema::table('courses', function (Blueprint $table) {
            // Menambahkan kolom baru yang dibutuhkan
            $table->string('title'); // Judul materi
            $table->text('description'); // Deskripsi materi
            $table->string('category')->nullable(); // Kategori materi (optional)
            $table->string('thumbnail')->nullable(); // Thumbnail gambar materi (optional)
            $table->string('file')->nullable(); // File materi (PDF, video, dll) (optional)
        });
    }

    public function down()
    {
        Schema::table('courses', function (Blueprint $table) {
            // Menghapus kolom yang sudah ditambahkan
            $table->dropColumn(['title', 'description', 'category', 'thumbnail', 'file']);
        });
    }
}
