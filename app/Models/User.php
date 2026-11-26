<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = ['admin', 'campus_staff', 'student'];

    // `role` sengaja TIDAK mass-assignable.
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isStaff(): bool { return $this->role === 'campus_staff'; }
    public function isStudent(): bool { return $this->role === 'student'; }

    public function reports(): HasMany { return $this->hasMany(ExpenditureReport::class); }
    public function reviews(): HasMany { return $this->hasMany(FacilityReview::class); }

    public function roleLabel(): string
    {
        return ['admin' => 'Admin / Auditor', 'campus_staff' => 'Staf Kampus', 'student' => 'Mahasiswa'][$this->role] ?? $this->role;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'campus_staff' => route('staff.dashboard'),
            default => route('student.dashboard'),
        };
    }
}
