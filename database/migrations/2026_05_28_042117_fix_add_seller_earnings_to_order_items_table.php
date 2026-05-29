<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('order_items', 'seller_id')) {
                $table->foreignId('seller_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('order_items', 'admin_commission')) {
                $table->decimal('admin_commission', 10, 2)
                    ->default(0)
                    ->after('subtotal');
            }

            if (! Schema::hasColumn('order_items', 'seller_earnings')) {
                $table->decimal('seller_earnings', 10, 2)
                    ->default(0)
                    ->after('admin_commission');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'seller_id')) {
                $table->dropConstrainedForeignId('seller_id');
            }

            if (Schema::hasColumn('order_items', 'admin_commission')) {
                $table->dropColumn('admin_commission');
            }

            if (Schema::hasColumn('order_items', 'seller_earnings')) {
                $table->dropColumn('seller_earnings');
            }
        });
    }
};