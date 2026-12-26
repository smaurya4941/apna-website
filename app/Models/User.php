<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\Initials;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /** Role => what it may do. */
    public const ROLES = [
        self::ROLE_ADMIN => 'Admin: everything, including leads, settings and users',
        self::ROLE_EDITOR => 'Editor: website content only',
    ];

    public const ROLE_ADMIN = 'admin';

    public const ROLE_EDITOR = 'editor';

    // role and is_active are not mass assignable: only trusted code may set them.
    protected $attributes = [
        'role' => self::ROLE_EDITOR,
        'is_active' => true,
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
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** Without this account nobody could manage users any more. */
    public function isLastActiveAdmin(): bool
    {
        return $this->isAdmin() && $this->is_active && ! static::query()
            ->whereKeyNot($this->getKey())
            ->where('role', self::ROLE_ADMIN)
            ->where('is_active', true)
            ->exists();
    }

    public function initials(): string
    {
        return Initials::of($this->name);
    }
}
