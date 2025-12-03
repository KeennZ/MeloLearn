<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            if (!Schema::hasColumn('materials', 'category_id')) {
                $table->foreignId('category_id')->nullable()
                      ->after('guru_id')
                      ->constrained('category')->nullOnDelete();
            }
            if (!Schema::hasColumn('materials', 'visibility')) {
                $table->enum('visibility', ['draft','published'])
                      ->default('draft')
                      ->after('content');
            }
            if (!Schema::hasColumn('materials', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('visibility');
            }
            if (!Schema::hasColumn('materials', 'deleted_at')) {
                $table->softDeletes(); // kolom deleted_at untuk SoftDeletes
            }
        });
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            if (Schema::hasColumn('materials','deleted_at'))   $table->dropSoftDeletes();
            if (Schema::hasColumn('materials','published_at')) $table->dropColumn('published_at');
            if (Schema::hasColumn('materials','visibility'))   $table->dropColumn('visibility');
            if (Schema::hasColumn('materials','category_id'))  $table->dropConstrainedForeignId('category_id');
        });
    }
};
