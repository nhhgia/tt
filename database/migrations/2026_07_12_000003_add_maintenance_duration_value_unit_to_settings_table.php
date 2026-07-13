<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->integer('maintenance_duration_value')->default(1)->after('maintenance_active');
            $table->string('maintenance_duration_unit')->default('hour')->after('maintenance_duration_value');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['maintenance_duration_value', 'maintenance_duration_unit']);
        });
    }
};