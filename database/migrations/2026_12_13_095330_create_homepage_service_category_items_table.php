<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_service_category_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('homepage_service_category_id');

            $table->string('service_type', 30);
            $table->unsignedBigInteger('service_id');

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->foreign(
                'homepage_service_category_id',
                'hsc_items_category_fk'
            )
                ->references('id')
                ->on('homepage_service_categories')
                ->cascadeOnDelete();

            $table->unique(
                [
                    'homepage_service_category_id',
                    'service_type',
                    'service_id',
                ],
                'hsc_item_unique'
            );

            $table->index(
                ['service_type', 'service_id'],
                'hsc_service_lookup_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_service_category_items');
    }
};
