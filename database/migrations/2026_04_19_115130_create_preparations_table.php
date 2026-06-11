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
        Schema::create('preparations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')->constrained('appointments')->restrictOnDelete();
            $table->foreignId('nurse_id')->constrained('users')->restrictOnDelete();

            $table->boolean('is_prepared')->default(false);

            $table->decimal('weight_before', 6, 3)->nullable();
            $table->string('blood_pressure_before')->nullable();

            $table->decimal('weight_after', 6, 3)->nullable();
            $table->string('blood_pressure_after')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preparations');
    }
};
