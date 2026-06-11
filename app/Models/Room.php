<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;


class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'is_infectious',
        'day',
        'appointment_time',
    ];

    protected $casts = [
        'is_infectious' => 'boolean',
    ];


    public function beds()
    {
        return $this->hasMany(Bed::class);
    }


    public function appointments()
    {
        return $this->hasManyThrough(Appointment::class, Bed::class);
    }
   
    public function getDayArabicAttribute()
    {
        return [
            'saturday' => 'السبت',
            'sunday' => 'الأحد',
            'monday' => 'الاثنين',
            'tuesday' => 'الثلاثاء',
            'wednesday' => 'الأربعاء',
            'thursday' => 'الخميس',
        ][$this->day] ?? $this->day;
    }

    public function getAppointmentTimeFormattedAttribute()
    {
        if (!$this->appointment_time) {
            return null;
        }
        
        $time = \Carbon\Carbon::parse($this->appointment_time);
        $ampm = $time->format('A') === 'AM' ? 'صباحاً' : 'مساءً';
        return $time->format('g:i') . ' ' . $ampm;
    }

    // public function appointments()
    // {
    //     return $this->hasManyThrough(
    //         Appointment::class,
    //         Bed::class,
    //         'room_id',
    //         'bed_id',
    //         'id',
    //         'id'
    //     );
    // }


    public function scopeSearch(Builder $query, ?string $searchTerm)
    {
        if ($searchTerm) {
            $query->where(function (Builder $q) use ($searchTerm) {
                $q->where('room_number', 'like', '%' . $searchTerm . '%')
                    ->orWhere('day', 'like', '%' . $searchTerm . '%')
                    ->orWhere('appointment_time', 'like', '%' . $searchTerm . '%');
            });
        }
        return $query;
    }


    public function scopeFilterByDay(Builder $query, ?string $day)
    {
        if ($day) {
            $query->where('day', $day);
        }
        return $query;
    }


    public function scopeFilterByTime(Builder $query, ?string $time)
    {
        if ($time) {
            $query->where('appointment_time', $time);
        }
        return $query;
    }


    public function scopeFilterByInfectious(Builder $query, ?string $isInfectious)
    {
        if (!is_null($isInfectious)) {
            $query->where('is_infectious', $isInfectious);
        }
        return $query;
    }
}
