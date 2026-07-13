<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->integer('maintenance_duration_minutes')->default(0)->after('maintenance_duration');
            $table->integer('maintenance_duration_seconds')->default(0)->after('maintenance_duration_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['maintenance_duration_minutes', 'maintenance_duration_seconds']);
        });
    }
};