<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class PatientInfo extends Model
{
    use HasFactory;

    protected $table = 'patients_info';

    protected $fillable = [
        'user_id',
        'birth_day',
        'is_infectious',
        'gender',
        'address',
        'status',
        'name_companion',
        'phone_number_companion',
        'relation_companion',
    ];

    protected $casts = [
        'birth_day' => 'date',
        'is_infectious' => 'boolean',
    ];


    public function getAgeAttribute()
    {
        return $this->birth_day?->age;
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patients_info_id');
    }


    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'active' => 'نشط',
            'inactive' => 'غير نشط',
            'recovered' => 'متعافي',
            'traveling' => 'مسافر',
            default => 'غير محدد',
        };
    }
    
    public function schedules()
    {
        return $this->hasMany(PatientSchedule::class, 'patients_info_id');
    }
}
