<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_printings', function (Blueprint $table) {
            $table->id();

            // Service information
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            // Pricing
            $table->enum('pricing_type', [
                'fixed',
                'per_page',
                'per_copy',
                'per_unit',
                'per_sqm',
                'quotation',
            ])->default('fixed');

            $table->decimal('price', 12, 2)->nullable();
            $table->unsignedInteger('minimum_quantity')->default(1);

            // Service delivery
            $table->string('turnaround_time')->nullable();

            // Availability
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_printings');
    }
};
