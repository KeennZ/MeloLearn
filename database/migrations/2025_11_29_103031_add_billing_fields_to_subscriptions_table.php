<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // cek dulu, biar nggak error kalau sudah ada
            if (!Schema::hasColumn('subscriptions', 'total')) {
                $table->unsignedInteger('total')->after('order_number');
            }

            if (!Schema::hasColumn('subscriptions', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('total');
            }

            if (!Schema::hasColumn('subscriptions', 'status')) {
                $table->enum('status', ['pending', 'success', 'failed'])
                      ->default('pending')
                      ->after('payment_method');
            }

            if (!Schema::hasColumn('subscriptions', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            if (Schema::hasColumn('subscriptions', 'total')) {
                $table->dropColumn('total');
            }
            if (Schema::hasColumn('subscriptions', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
            if (Schema::hasColumn('subscriptions', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('subscriptions', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
        });
    }
};
