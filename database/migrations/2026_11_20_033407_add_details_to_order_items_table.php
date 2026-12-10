
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('order_id')
                ->after('id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('menu_id')
                ->nullable()
                ->after('order_id')
                ->constrained('menus')
                ->nullOnDelete();

            $table->string('menu_name')->after('menu_id');
            $table->unsignedInteger('quantity')->after('menu_name');
            $table->decimal('unit_price', 12, 2)->after('quantity');
            $table->decimal('subtotal', 12, 2)->after('unit_price');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['menu_id']);

            $table->dropColumn([
                'order_id',
                'menu_id',
                'menu_name',
                'quantity',
                'unit_price',
                'subtotal',
            ]);
        });
    }
};
