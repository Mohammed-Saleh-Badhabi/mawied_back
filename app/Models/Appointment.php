<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patients_info_id',
        'bed_id',
        'nurse_id',
        'appointment_date',
        'appointment_time',
        'state',
        'notes',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($appointment) {
            if ($appointment->preparation) {
                $appointment->preparation()->delete();
            }
        });
    }

    // ==========================================
    // العلاقات (Relationships)
    // ==========================================

    public function patient()
    {
        return $this->belongsTo(PatientInfo::class, 'patients_info_id');
    }

    public function bed()
    {
        return $this->belongsTo(Bed::class);
    }

    public function room()
    {
        return $this->hasOneThrough(Room::class, Bed::class, 'id', 'id', 'bed_id', 'room_id');
    }

    public function nurse()
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }

    public function preparation()
    {
        return $this->hasOne(Preparation::class);
    }

    // ==========================================
    // النطاقات المحلية (Local Scopes) للبحث والفلترة
    // ==========================================

    /**
     * دالة مساعدة لعمل الـ Joins المطلوبة مرة واحدة فقط
     */
    public function scopeWithRoomDetails(Builder $query)
    {
        return $query->select('appointments.*')
            ->join('beds', 'appointments.bed_id', '=', 'beds.id')
            ->join('rooms', 'beds.room_id', '=', 'rooms.id');
    }

    /**
     * نطاق البحث (برقم الغرفة أو اسم الممرض)
     */
    public function scopeSearch(Builder $query, ?string $searchTerm)
    {
        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('rooms.room_number', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('nurse', function ($n) use ($searchTerm) {
                        $n->where('name', 'like', '%' . $searchTerm . '%');
                    });
            });
        }
        return $query;
    }

    /**
     * نطاق الفلترة بنوع الغرفة (عزل أو عادية)
     */
    public function scopeFilterInfectious(Builder $query ,mixed $isInfectious)
    {
        if (!is_null($isInfectious) && $isInfectious !== '') {
            $query->where('rooms.is_infectious', $isInfectious);
        }
        return $query;
    }

    /**
     * نطاق الترتيب حسب امتلاء الغرفة
     */
    public function scopeSortByFullness(Builder $query, ?string $sortType)
    {
        if ($sortType) {
            $direction = $sortType === 'full' ? 'DESC' : 'ASC';
            $query->orderByRaw("(
                SELECT COUNT(*)
                FROM appointments a2
                INNER JOIN beds b2 ON a2.bed_id = b2.id
                WHERE b2.room_id = rooms.id
            ) $direction");
        } else {
            $query->latest('appointments.created_at');
        }
        return $query;
    }
}
