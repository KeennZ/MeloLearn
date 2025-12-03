<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
   Schema::table('category', function (Blueprint $table) {
    if (!Schema::hasColumn('category', 'slug')) {
        $table->string('slug')->nullable()->after('name');
    }
});
}

public function down()
{
    Schema::table('category', function (Blueprint $table) {
        $table->dropColumn('slug');
    });
}

};
