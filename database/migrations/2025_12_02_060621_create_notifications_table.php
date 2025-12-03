<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('guru_id');
        $table->string('message');
        $table->timestamp('read_at')->nullable();
        $table->timestamps();

        $table->foreign('guru_id')->references('id')->on('users')->onDelete('cascade');
    });
}
};
