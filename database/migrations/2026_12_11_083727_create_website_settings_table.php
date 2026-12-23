<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();

            // Branding
            $table->string('business_name')->default('Skillful Computers');
            $table->string('tagline')->default('and Modernizers');
            $table->string('logo_path')->nullable();

            // Contact information
            $table->string('contact_location')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('contact_email')->nullable();
            $table->boolean('contact_bar_enabled')->default(true);

            // Contact bar colours
            $table->string('contact_bg_color', 7)->default('#102544');
            $table->string('contact_text_color', 7)->default('#FFFFFF');
            $table->string('contact_icon_color', 7)->default('#FFC857');

            // Main header colours
            $table->string('header_bg_color', 7)->default('#FFFFFF');
            $table->string('header_border_color', 7)->default('#E4EAF1');

            // Navigation colours
            $table->string('nav_text_color', 7)->default('#43546A');
            $table->string('nav_hover_color', 7)->default('#F07828');

            // Order button
            $table->string('order_button_text')->default('Place an Order');
            $table->string('order_button_bg_color', 7)->default('#F07828');
            $table->string('order_button_text_color', 7)->default('#FFFFFF');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};
