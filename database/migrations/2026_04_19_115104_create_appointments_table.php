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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patients_info_id')->constrained('patients_info')->restrictOnDelete();
            $table->foreignId('bed_id')->constrained('beds')->restrictOnDelete();

            $table->foreignId('nurse_id')->nullable()->constrained('users')->nullOnDelete();

            $table->dateTime('appointment_date');

            $table->enum('state', ['pending', 'active', 'completed', 'cancelled'])->default('pending');

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['bed_id', 'appointment_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
