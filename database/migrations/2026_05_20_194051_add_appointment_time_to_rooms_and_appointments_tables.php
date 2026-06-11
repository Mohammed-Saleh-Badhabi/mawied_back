<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->time('appointment_time')->nullable()->after('period');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->time('appointment_time')->nullable()->after('period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('appointment_time');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('appointment_time');
        });
    }
};
