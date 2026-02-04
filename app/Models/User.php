<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'avatar_updated_at',
        'role_id',
        'theme_mode',
        'bg_color',
        'text_color',
        'font_family',
        'accent_color',
        'border_radius',
        'google_id',
        'yandex_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'avatar_updated_at' => 'datetime',
        ];
    }

    // Методы для работы с ролями
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
    public function getAvatarUrlAttribute()
{
    if (!$this->avatar) {
        return null;
    }
    
    if (str_starts_with($this->avatar, 'avatar')) {
        return asset('images/avatars/' . $this->avatar);
    } else {
        return asset('images/customavatars/' . $this->avatar);
    }
}

    public function hasRole(string $roleSlug): bool
    {
        return $this->role && $this->role->slug === $roleSlug;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isUser(): bool
    {
        return $this->hasRole('user');
    }
    
    // Получить CSS стили пользователя
    public function getCssStyles()
    {
        return [
            'bg_color' => $this->bg_color ?? '#ffffff',
            'text_color' => $this->text_color ?? '#333333',
            'font_family' => $this->font_family ?? 'Arial',
            'accent_color' => $this->accent_color ?? '#0d6efd',
            'border_radius' => $this->border_radius ?? '10px',
            'theme_mode' => $this->theme_mode ?? 'light',
        ];
    }
}