<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientSchedule extends Model
{
    protected $fillable = ['patients_info_id', 'room_id'];

    // Accessors لجلب البيانات من الغرفة مباشرة
    public function getDayAttribute()
    {
        return $this->room ? $this->room->day : null;
    }

    public function getAppointmentTimeAttribute()
    {
        return $this->room ? $this->room->appointment_time : null;
    }

    public function patient()
    {
        return $this->belongsTo(PatientInfo::class, 'patients_info_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}
