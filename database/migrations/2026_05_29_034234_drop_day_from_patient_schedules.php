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
        Schema::table('patient_schedules', function (Blueprint $table) {
            // إضافة قيد فريد جديد يمنع تسجيل نفس المريض في نفس الغرفة مرتين أولاً لكي تعتمد عليه الـ Foreign Key
            $table->unique(['patients_info_id', 'room_id'], 'pt_sch_pt_info_room_unique');
            
            $table->dropUnique('patient_schedules_patients_info_id_day_unique');
            $table->dropColumn('day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_schedules', function (Blueprint $table) {
            $table->dropUnique('pt_sch_pt_info_room_unique');
            $table->enum('day', ['saturday','sunday','monday','tuesday','wednesday','thursday'])->nullable();
            
            $table->unique(['patients_info_id', 'day'], 'patient_schedules_patients_info_id_day_unique');
        });
    }
};
