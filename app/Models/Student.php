<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'full_name',
        'gender',
        'date_of_birth',
        'address',
        'phone_number',
        'email',
        'admission_date',
        'status',
        'profile_photo',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'admission_date' => 'date',
    ];

    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo && file_exists(storage_path('app/public/' . $this->profile_photo))) {
            return asset('storage/' . $this->profile_photo);
        }
        return asset('images/default-avatar.png');
    }

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->diffInYears(now());
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active'    => 'success',
            'inactive'  => 'secondary',
            'graduated' => 'primary',
            'suspended' => 'danger',
            default     => 'secondary',
        };
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
              ->orWhere('student_id', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone_number', 'like', "%{$search}%");
        });
    }

    public function scopeFilterGender($query, ?string $gender)
    {
        if ($gender) {
            return $query->where('gender', $gender);
        }
        return $query;
    }

    public function scopeFilterStatus($query, ?string $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public static function generateStudentId(): string
    {
        $year = date('Y');
        $lastStudent = self::whereYear('created_at', $year)->latest()->first();
        $number = $lastStudent ? (int) substr($lastStudent->student_id, -4) + 1 : 1;
        return 'STU-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}