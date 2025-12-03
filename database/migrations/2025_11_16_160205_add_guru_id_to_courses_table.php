<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('courses', function (Blueprint $table) {
        $table->unsignedBigInteger('guru_id')->nullable();  // Menambahkan kolom guru_id
        $table->foreign('guru_id')->references('id')->on('users')->onDelete('cascade');  // Menambahkan relasi ke tabel users
    });
}

public function down()
{
    Schema::table('courses', function (Blueprint $table) {
        $table->dropForeign(['guru_id']);
        $table->dropColumn('guru_id');
    });
}

};

