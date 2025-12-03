<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_bio_to_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBioToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom 'bio' ke tabel 'users'
            $table->text('bio')->nullable()->after('email'); // Kolom bio ditambahkan setelah kolom email
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom 'bio' jika migration di-reverse
            $table->dropColumn('bio');
        });
    }
}
