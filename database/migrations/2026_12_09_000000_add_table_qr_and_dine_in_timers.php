<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mejas', function (Blueprint $table) {
            $table->char('qr_token', 32)->nullable()->unique();
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('dine_in_deadline_at')->nullable();
            $table->timestamp('dine_in_closed_at')->nullable();
            $table->index(['dine_in_closed_at', 'dine_in_deadline_at'], 'orders_dine_in_monitoring_index');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_dine_in_monitoring_index');
            $table->dropColumn(['dine_in_deadline_at', 'dine_in_closed_at']);
        });
        Schema::table('mejas', function (Blueprint $table) {
            $table->dropUnique(['qr_token']);
            $table->dropColumn('qr_token');
        });
    }
};
