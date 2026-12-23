<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_page_contents', function (Blueprint $table) {
            $table->id();

            // Hero Section
            $table->string('hero_heading')->nullable();
            $table->text('hero_subheading')->nullable();
            $table->string('hero_image')->nullable();

            // Who We Are
            $table->string('about_heading')->nullable();
            $table->longText('about_description')->nullable();
            $table->string('about_image')->nullable();

            // Our Story
            $table->string('story_heading')->nullable();
            $table->longText('story_description')->nullable();

            // Mission and Vision
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();

            // Call to Action
            $table->string('cta_heading')->nullable();
            $table->text('cta_description')->nullable();
            $table->string('cta_button_text')->nullable();
            $table->string('cta_button_url')->nullable();

            // Section Visibility
            $table->boolean('show_hero')->default(true);
            $table->boolean('show_about')->default(true);
            $table->boolean('show_story')->default(true);
            $table->boolean('show_mission_vision')->default(true);
            $table->boolean('show_cta')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_page_contents');
    }
};
