<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';



    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone_number',
        'email',
        'role',
        'password',
        'is_active',
        'avatar',
        'fcm_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function patientInfo()
    {
        return $this->hasOne(PatientInfo::class, 'user_id');
    }

    public function nurseAppointments()
    {
        return $this->hasMany(Appointment::class, 'nurse_id');
    }

    public function nursePreparations()
    {
        return $this->hasMany(Preparation::class, 'nurse_id');
    }


    //ners
    public function scopeNurses(Builder $query)
    {
        return $query->where('role', 'nurse');
    }


    public function scopeSearch(Builder $query, ?string $searchTerm)
    {
        if ($searchTerm) {

            $query->where(function (Builder $q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('phone_number', 'like', '%' . $searchTerm . '%');
            });
        }
        return $query;
    }


    public function scopeFilterByStatus(Builder $query, ?string $status)
    {
        if (!is_null($status)) {
            $query->where('is_active', $status);
        }
        return $query;
    }

    public function appointments()
    {
       
        return $this->hasMany(Appointment::class, 'nurse_id');
    }

    //
    // فلتر لجلب المرضى فقط مع علاقة patientInfo
    public function scopePatients(Builder $query)
    {
        return $query->where('role', 'patient')->with('patientInfo');
    }

    // فلتر الجنس للمرضى
    public function scopeFilterByGender(Builder $query, ?string $gender)
    {
        if ($gender) {
            $query->whereHas('patientInfo', function (Builder $q) use ($gender) {
                $q->where('gender', $gender);
            });
        }
        return $query;
    }

    // فلتر الحالة للمرضى
    public function scopeFilterPatientByStatus(Builder $query, ?string $status)
    {
        if ($status) {
            $query->whereHas('patientInfo', function (Builder $q) use ($status) {
                $q->where('status', $status);
            });
        }
        return $query;
    }

    // فلتر العمر للمرضى
    public function scopeFilterByAge(Builder $query, ?int $age)
    {
        if ($age) {
            $query->whereHas('patientInfo', function (Builder $q) use ($age) {
                $q->whereRaw('TIMESTAMPDIFF(YEAR, birth_day, CURDATE()) = ?', [$age]);
            });
        }
        return $query;
    }

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }
}
