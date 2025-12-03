<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('materials', function (Blueprint $table) {
        $table->boolean('is_starred')->default(false); // Menambahkan kolom is_starred dengan default false
    });
}

public function down()
{
    Schema::table('materials', function (Blueprint $table) {
        $table->dropColumn('is_starred'); // Menghapus kolom is_starred jika migration dirollback
    });
}

};
