<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('materials', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('content');
        $table->foreignId('guru_id')->constrained('users')->onDelete('cascade'); // Kolom guru_id mengacu ke tabel users
        $table->timestamps();
    }); 
}


};
