
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();

            $table->string('name')->unique();

            $table->string('base_unit', 10);

            $table->decimal('stock', 14, 3)->default(0);

            $table->decimal('min_stock', 14, 3)->default(0);

            $table->decimal('price_per_base_unit', 14, 4)->default(0);

            $table->timestamp('price_updated_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
