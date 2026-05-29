<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'admin_commission')) {
                $table->decimal('admin_commission', 10, 2)
                    ->default(0)
                    ->after('total_amount');
            }

            if (! Schema::hasColumn('orders', 'seller_earnings')) {
                $table->decimal('seller_earnings', 10, 2)
                    ->default(0)
                    ->after('admin_commission');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'seller_earnings')) {
                $table->dropColumn('seller_earnings');
            }

            if (Schema::hasColumn('orders', 'admin_commission')) {
                $table->dropColumn('admin_commission');
            }
        });
    }
};