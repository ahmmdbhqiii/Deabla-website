<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'order_id')) {
                $table->string('order_id')->unique()->after('id');
            }
            if (! Schema::hasColumn('orders', 'price')) {
                $table->unsignedInteger('price')->default(350000)->after('product');
            }
            if (! Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('Pending')->after('payment_method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['order_id', 'price', 'status'],
                fn (string $column) => Schema::hasColumn('orders', $column),
            ));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
