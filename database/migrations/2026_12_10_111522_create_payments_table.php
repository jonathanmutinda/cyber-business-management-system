<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->restrictOnDelete();

            // Payment details
            $table->string('payment_method');
            $table->decimal('amount', 12, 2);

            // pending, completed, failed or cancelled
            $table->string('status')->default('pending');

            // M-PESA transaction information
            $table->string('phone_number', 20)->nullable();
            $table->string('transaction_reference')->nullable()->unique();

            $table->string('merchant_request_id')->nullable()->index();
            $table->string('checkout_request_id')->nullable()->unique();

            // Safaricom callback information
            $table->string('result_code')->nullable();
            $table->text('result_description')->nullable();
            $table->json('callback_payload')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
