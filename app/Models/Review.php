<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'content', 'rating', 'is_approved', 'parent_id',
        'likes', 'dislikes', 'likes_count', 'dislikes_count'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'rating' => 'integer',
        'likes_count' => 'integer',
        'dislikes_count' => 'integer',
    ];

    protected $with = ['user', 'replies.user'];
    
    protected $appends = ['has_liked', 'has_disliked'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(Review::class, 'parent_id')->orderBy('created_at', 'asc');
    }

    public function parent()
    {
        return $this->belongsTo(Review::class, 'parent_id');
    }

    public function getLikesAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setLikesAttribute($value)
    {
        $this->attributes['likes'] = json_encode($value);
    }

    public function getDislikesAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setDislikesAttribute($value)
    {
        $this->attributes['dislikes'] = json_encode($value);
    }

    public function getHasLikedAttribute()
    {
        if (!auth()->check()) {
            return false;
        }
        return in_array(auth()->id(), $this->likes);
    }

    public function getHasDislikedAttribute()
    {
        if (!auth()->check()) {
            return false;
        }
        return in_array(auth()->id(), $this->dislikes);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }
}