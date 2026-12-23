<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_inquiries', function (Blueprint $table) {
            $table->id();

            $table->string('full_name');
            $table->string('phone_number', 30);
            $table->string('email')->nullable();

            $table->string('category');
            $table->string('item_service');

            $table->unsignedInteger('quantity')->nullable()->default(1);

            $table->string('delivery_method')->nullable();
            $table->date('required_date')->nullable();

            $table->text('order_details');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_inquiries');
    }
};
