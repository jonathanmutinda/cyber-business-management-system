<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            // Identifies which catalogue supplied the item
            $table->string('catalogue_type');
            $table->unsignedBigInteger('catalogue_item_id');

            // Historical snapshot of the purchased item
            $table->string('item_name');
            $table->decimal('unit_price', 12, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('line_total', 12, 2);

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index([
                'catalogue_type',
                'catalogue_item_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
