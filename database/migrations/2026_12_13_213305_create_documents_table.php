<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            // Document information
            $table->string('title');
            $table->text('description');
            $table->string('category')->nullable();

            // Official source information
            $table->string('source_name')->nullable();
            $table->string('source_url', 2048);

            // Card button labels
            $table->string('view_button_label')->default('View Document');
            $table->string('print_button_label')->default('Request Printing');

            // Display management
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('display_order')->default(0);

            $table->timestamps();

            // Indexes for public homepage queries
            $table->index(['is_active', 'display_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
