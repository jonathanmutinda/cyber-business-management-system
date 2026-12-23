<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 30)->unique();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        // Import existing online inquiries first.
        DB::table('online_inquiries')
            ->whereNotNull('full_name')
            ->whereNotNull('phone_number')
            ->orderBy('id')
            ->chunk(500, function ($inquiries) {
                foreach ($inquiries as $inquiry) {
                    $name = trim($inquiry->full_name);
                    $phone = $this->normalizePhone($inquiry->phone_number);

                    if ($name === '' || $phone === '') {
                        continue;
                    }

                    DB::table('customers')->updateOrInsert(
                        ['phone' => $phone],
                        [
                            'name' => $name,
                            'email' => $inquiry->email,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );
                }
            });

        // Import existing orders and preserve inquiry emails.
        DB::table('orders')
            ->whereNotNull('customer_name')
            ->whereNotNull('customer_phone')
            ->orderBy('id')
            ->chunk(500, function ($orders) {
                foreach ($orders as $order) {
                    $name = trim($order->customer_name);
                    $phone = $this->normalizePhone($order->customer_phone);

                    if ($name === '' || $phone === '') {
                        continue;
                    }

                    $existing = DB::table('customers')
                        ->where('phone', $phone)
                        ->first();

                    if ($existing) {
                        DB::table('customers')
                            ->where('id', $existing->id)
                            ->update([
                                'name' => $name,
                                'updated_at' => now(),
                            ]);
                    } else {
                        DB::table('customers')->insert([
                            'name' => $name,
                            'phone' => $phone,
                            'email' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            });
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', trim($phone));

        if (str_starts_with($digits, '254')) {
            return '+' . $digits;
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '+254' . substr($digits, 1);
        }

        return $digits;
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
