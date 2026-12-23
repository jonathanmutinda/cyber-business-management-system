<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_page_contents', function (Blueprint $table) {
            $table->string('why_choose_us_heading')->nullable();
            $table->text('why_choose_us_description')->nullable();
            $table->json('why_choose_us_items')->nullable();

            $table->string('core_values_heading')->nullable();
            $table->json('core_values_items')->nullable();

            $table->string('what_we_do_heading')->nullable();
            $table->text('what_we_do_description')->nullable();
            $table->json('what_we_do_items')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('about_page_contents', function (Blueprint $table) {
            $table->dropColumn([
                'why_choose_us_heading',
                'why_choose_us_description',
                'why_choose_us_items',
                'core_values_heading',
                'core_values_items',
                'what_we_do_heading',
                'what_we_do_description',
                'what_we_do_items',
            ]);
        });
    }
};
