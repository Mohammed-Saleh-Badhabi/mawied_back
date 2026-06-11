<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add appointment_time to patient_schedules
        Schema::table('patient_schedules', function (Blueprint $table) {
            $table->time('appointment_time')->nullable()->after('period');
        });

        // 2. Migrate data
        DB::table('rooms')->where('period', 'morning')->whereNull('appointment_time')->update(['appointment_time' => '08:00:00']);
        DB::table('rooms')->where('period', 'afternoon')->whereNull('appointment_time')->update(['appointment_time' => '14:00:00']);
        DB::table('rooms')->where('period', 'evening')->whereNull('appointment_time')->update(['appointment_time' => '20:00:00']);

        DB::table('appointments')->where('period', 'morning')->whereNull('appointment_time')->update(['appointment_time' => '08:00:00']);
        DB::table('appointments')->where('period', 'afternoon')->whereNull('appointment_time')->update(['appointment_time' => '14:00:00']);
        DB::table('appointments')->where('period', 'evening')->whereNull('appointment_time')->update(['appointment_time' => '20:00:00']);

        DB::table('patient_schedules')->where('period', 'morning')->update(['appointment_time' => '08:00:00']);
        DB::table('patient_schedules')->where('period', 'afternoon')->update(['appointment_time' => '14:00:00']);
        DB::table('patient_schedules')->where('period', 'evening')->update(['appointment_time' => '20:00:00']);

        // 3. Update unique constraint on appointments
        Schema::table('appointments', function (Blueprint $table) {
            // Drop old unique constraint (requires an index first to avoid fk drops in mysql sometimes, but since it's just unique, we drop it directly)
            $table->unique(['bed_id', 'appointment_date', 'appointment_time'], 'appt_bed_date_time_unique');
            $table->dropUnique('appointments_bed_id_appointment_date_period_unique');
        });

        // 4. Drop period columns
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('period');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('period');
        });

        Schema::table('patient_schedules', function (Blueprint $table) {
            $table->dropColumn('period');
        });
    }

    public function down(): void
    {
        // Re-add period columns
        Schema::table('rooms', function (Blueprint $table) {
            $table->enum('period', ['morning', 'afternoon', 'evening'])->nullable()->after('day');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->string('period')->nullable()->after('appointment_date');
        });

        Schema::table('patient_schedules', function (Blueprint $table) {
            $table->enum('period', ['morning', 'afternoon', 'evening'])->nullable()->after('day');
        });

        // Revert data
        DB::table('rooms')->whereTime('appointment_time', '<', '12:00:00')->update(['period' => 'morning']);
        DB::table('rooms')->whereTime('appointment_time', '>=', '12:00:00')->whereTime('appointment_time', '<', '18:00:00')->update(['period' => 'afternoon']);
        DB::table('rooms')->whereTime('appointment_time', '>=', '18:00:00')->update(['period' => 'evening']);

        DB::table('appointments')->whereTime('appointment_time', '<', '12:00:00')->update(['period' => 'morning']);
        DB::table('appointments')->whereTime('appointment_time', '>=', '12:00:00')->whereTime('appointment_time', '<', '18:00:00')->update(['period' => 'afternoon']);
        DB::table('appointments')->whereTime('appointment_time', '>=', '18:00:00')->update(['period' => 'evening']);

        DB::table('patient_schedules')->whereTime('appointment_time', '<', '12:00:00')->update(['period' => 'morning']);
        DB::table('patient_schedules')->whereTime('appointment_time', '>=', '12:00:00')->whereTime('appointment_time', '<', '18:00:00')->update(['period' => 'afternoon']);
        DB::table('patient_schedules')->whereTime('appointment_time', '>=', '18:00:00')->update(['period' => 'evening']);

        // Revert constraints
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropUnique('appt_bed_date_time_unique');
            $table->unique(['bed_id', 'appointment_date', 'period'], 'appointments_bed_id_appointment_date_period_unique');
        });

        // Drop appointment_time from patient_schedules
        Schema::table('patient_schedules', function (Blueprint $table) {
            $table->dropColumn('appointment_time');
        });
    }
};
