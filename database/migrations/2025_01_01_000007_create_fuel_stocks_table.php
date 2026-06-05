<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fuel_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fuel_station_id')->constrained()->cascadeOnDelete();
            $table->decimal('opening_stock', 12, 2)->default(0);
            $table->decimal('received_stock', 12, 2)->default(0);
            $table->decimal('issued_stock', 12, 2)->default(0);
            $table->decimal('closing_stock', 12, 2)->default(0);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->date('stock_date');
            $table->timestamps();

            $table->unique(['fuel_type_id', 'fuel_station_id', 'stock_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_stocks');
    }
};
