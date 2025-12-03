<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('user_material_access', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('material_id');
        $table->timestamps();

        // Relasi
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('user_material_access');
}

};
