<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_schedules', function (Blueprint $table) {
            $table->id();


            $table->foreignId('patients_info_id')->constrained('patients_info')->cascadeOnDelete();


            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();


            $table->enum('day', ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday']);
            $table->enum('period', ['morning', 'afternoon', 'evening']);

            $table->timestamps();

           
            $table->unique(['patients_info_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_schedules');
    }
};
