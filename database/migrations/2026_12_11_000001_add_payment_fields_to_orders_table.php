<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_gateway', 30)->nullable()->after('status');
            $table->string('payment_status', 30)->default('unpaid')->index()->after('payment_gateway');
            $table->string('payment_reference', 100)->nullable()->unique()->after('payment_status');
            $table->string('payment_token')->nullable()->after('payment_reference');
            $table->string('payment_url')->nullable()->after('payment_token');
            $table->string('payment_method', 50)->nullable()->after('payment_url');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['payment_reference']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn([
                'payment_gateway',
                'payment_status',
                'payment_reference',
                'payment_token',
                'payment_url',
                'payment_method',
                'paid_at',
            ]);
        });
    }
};
