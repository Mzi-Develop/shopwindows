<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_id',
        'telegram_username',
        'telegram_first_name',
        'telegram_last_name',
        'email',
        'verification_code',
        'code_expires_at',
        'is_verified'
    ];

    protected $casts = [
        'code_expires_at' => 'datetime',
        'is_verified' => 'boolean'
    ];
}