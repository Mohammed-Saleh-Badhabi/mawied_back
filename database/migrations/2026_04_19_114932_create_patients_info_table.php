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
        Schema::create('patients_info', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('birth_day');
            $table->boolean('is_infectious')->default(false);
            $table->enum('gender',['male', 'female']);
            $table->string('address');
            $table->enum('status', ['active','inactive','recovered', 'traveling'])->default('active');
            $table->string('name_companion');
            $table->string('phone_number_companion');
            $table->string('relation_companion');
            $table->timestamps();

        });
    }
       

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients_info');
    }
};
