<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('maintenance_type');
            $table->text('description');
            $table->decimal('cost', 12, 2)->default(0);
            $table->date('maintenance_date');
            $table->date('next_maintenance_date')->nullable();
            $table->decimal('mileage_at_maintenance', 12, 2)->nullable();
            $table->string('vendor')->nullable();
            $table->string('status')->default('completed')->comment('pending, in_progress, completed');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
