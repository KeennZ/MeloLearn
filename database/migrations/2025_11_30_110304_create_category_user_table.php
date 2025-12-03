<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('category_user')) {
            Schema::create('category_user', function (Blueprint $t) {
               $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $t->foreignId('category_id')->constrained('category')->cascadeOnDelete();
                $t->primary(['user_id','category_id']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('category_user');
    }
};
