<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('government_services', 'image')) {
            Schema::table('government_services', function (Blueprint $table) {
                $table->string('image')->nullable()->after('short_description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('government_services', 'image')) {
            Schema::table('government_services', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};