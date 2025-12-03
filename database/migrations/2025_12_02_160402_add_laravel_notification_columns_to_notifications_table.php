<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('notifications', function (Blueprint $table) {
    if (!Schema::hasColumn('notifications', 'notifiable_type')) {
        $table->string('notifiable_type')->nullable();
    }
    if (!Schema::hasColumn('notifications', 'notifiable_id')) {
        $table->string('notifiable_id')->nullable();
    }
});

}

};
