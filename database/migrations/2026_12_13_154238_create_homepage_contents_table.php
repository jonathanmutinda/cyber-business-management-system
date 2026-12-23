<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_contents', function (Blueprint $table) {
            $table->id();

            $table->string('section');
            $table->string('content_key');
            $table->string('label');
            $table->longText('content_value')->nullable();

            $table->string('content_type')->default('text');

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['section', 'content_key']);
            $table->index('section');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_contents');
    }
};