<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tsc_services', 'image')) {
            Schema::table('tsc_services', function (Blueprint $table) {
                $table->string('image')->nullable()->after('short_description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tsc_services', 'image')) {
            Schema::table('tsc_services', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }
};