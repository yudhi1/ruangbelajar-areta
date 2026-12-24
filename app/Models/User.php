<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function children(): HasMany
    {
        return $this->hasMany(Child::class);
    }

    public function parentQuestions(): HasMany
    {
        return $this->hasMany(ParentQuestion::class);
    }

    public function quranSourceSubmissions(): HasMany
    {
        return $this->hasMany(QuranSourceSubmission::class);
    }

    public function isQuranContentReviewer(): bool
    {
        return in_array(strtolower(trim($this->email)), config('quran.reviewer_emails', []), true);
    }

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
}
