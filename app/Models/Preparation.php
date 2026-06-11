<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Preparation extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'nurse_id',
        'is_prepared',
        'weight_before',
        'blood_pressure_before',
        'weight_after',
        'blood_pressure_after',
        'notes',
    ];

    protected $casts = [
        'is_prepared' => 'boolean',
    ];

   
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }


    public function nurse()
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }
}
