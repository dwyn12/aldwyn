<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'status', 'usage_mode'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    public function households()
    {
        return $this->belongsToMany(Household::class, 'household_members')->withPivot('role')->withTimestamps();
    }

    public function ownedHouseholds()
    {
        return $this->hasMany(Household::class, 'owner_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isIndividual(): bool
    {
        return $this->usage_mode === 'individual';
    }

    public function isPartner(): bool
    {
        return in_array($this->usage_mode, ['partner', 'family'], true);
    }

    public function isFamily(): bool
    {
        return in_array($this->usage_mode, ['partner', 'family'], true);
    }
}
