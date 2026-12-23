<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_slides', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('highlighted_text')->nullable();
            $table->text('description')->nullable();

            $table->string('image_path');

            $table->string('primary_button_text')->nullable();
            $table->string('primary_button_link')->nullable();

            $table->string('secondary_button_text')->nullable();
            $table->string('secondary_button_link')->nullable();

            $table->string('text_alignment')->default('left');
            $table->unsignedTinyInteger('overlay_opacity')->default(60);

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_slides');
    }
};
