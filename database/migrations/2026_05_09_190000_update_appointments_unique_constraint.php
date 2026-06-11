<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            $table->index('bed_id', 'temp_bed_index');


            $table->dropUnique(['bed_id', 'appointment_date']);


            $table->unique(['bed_id', 'appointment_date', 'period']);

          
            $table->dropIndex('temp_bed_index');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->index('bed_id', 'temp_bed_index_down');
            $table->dropUnique(['bed_id', 'appointment_date', 'period']);
            $table->unique(['bed_id', 'appointment_date']);
            $table->dropIndex('temp_bed_index_down');
        });
    }
};
