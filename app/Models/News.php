<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class News extends Model
{
    
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'image',
        'author_id',
        'is_published',
        'published_at',
        'views',
        'source_id'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer'
    ];

    protected $appends = [
        'image_url',
        'reading_time',
        'formatted_date',
        'formatted_time',
        'formatted_created_at',
        'formatted_updated_at',
        'created_at_human',
        'updated_at_human',
        'status',
        'status_color',
        'author_name',
        'is_edited',
        'smart_date',
        'edit_time',
        'formatted_published_at',
        'published_at_human'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title) . '-' . Str::random(6);
            }
            
            if ($news->is_published && !$news->published_at) {
                $news->published_at = now();
            }
            
            if (auth()->check() && !$news->author_id) {
                $news->author_id = auth()->id();
            }
        });
        
        static::updating(function ($news) {
            if ($news->isDirty('is_published') && $news->is_published && !$news->published_at) {
                $news->published_at = now();
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Скоупы
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->where('published_at', '<=', now())
                    ->orderBy('published_at', 'desc');
    }

    public function scopeDraft($query)
    {
        return $query->where('is_published', false);
    }

    public function scopeLatest($query)
    {
        return $query->orderByRaw('COALESCE(published_at, created_at) DESC');
    }

    public function scopeWithAuthor($query)
    {
        return $query->with(['author' => function ($query) {
            $query->select('id', 'name', 'email', 'avatar');
        }]);
    }

    // Атрибуты
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-news.jpg');
    }

    public function getReadingTimeAttribute()
    {
        $content = strip_tags($this->content);
        $wordCount = str_word_count($content);
        
        if ($wordCount == 0) {
            return '1 мин.';
        }
        
        $minutes = ceil($wordCount / 200);
        
        if ($minutes == 0) {
            return '1 мин.';
        }
        
        return $minutes . ' мин.';
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d.m.Y');
    }

    public function getFormattedTimeAttribute()
    {
        return $this->created_at->format('H:i');
    }

    public function getFormattedPublishedAtAttribute()
    {
        if (!$this->published_at) {
            return null;
        }
        return [
            'date' => $this->published_at->format('d.m.Y'),
            'time' => $this->published_at->format('H:i'),
            'full' => $this->published_at->format('d.m.Y H:i'),
            'iso' => $this->published_at->toISOString(),
        ];
    }

    public function getPublishedAtHumanAttribute()
    {
        if (!$this->published_at) {
            return null;
        }
        
        $now = now();
        $publishedAt = $this->published_at;
        
        if ($publishedAt->diffInHours($now) > 5) {
            return $publishedAt->format('d.m.Y H:i');
        }
        
        return $publishedAt->diffForHumans();
    }

    public function getFormattedCreatedAtAttribute()
    {
        return [
            'date' => $this->created_at->format('d.m.Y'),
            'time' => $this->created_at->format('H:i'),
            'full' => $this->created_at->format('d.m.Y H:i'),
            'human' => $this->created_at_human,
            'iso' => $this->created_at->toISOString(),
        ];
    }

    public function getFormattedUpdatedAtAttribute()
    {
        return [
            'date' => $this->updated_at->format('d.m.Y'),
            'time' => $this->updated_at->format('H:i'),
            'full' => $this->updated_at->format('d.m.Y H:i'),
            'human' => $this->updated_at_human,
            'iso' => $this->updated_at->toISOString(),
        ];
    }

    public function getCreatedAtHumanAttribute()
    {
        $now = now();
        $createdAt = $this->created_at;
        
        if ($createdAt->diffInHours($now) > 5) {
            return $createdAt->format('d.m.Y H:i');
        }
        
        return $createdAt->diffForHumans();
    }

    public function getUpdatedAtHumanAttribute()
    {
        if (!$this->is_edited) {
            return null;
        }
        
        $now = now();
        $updatedAt = $this->updated_at;
        
        if ($updatedAt->diffInHours($now) > 5) {
            return $updatedAt->format('d.m.Y H:i');
        }
        
        return $updatedAt->diffForHumans();
    }

    public function getIsEditedAttribute()
    {
        return $this->updated_at->gt($this->created_at->addMinutes(1));
    }

    public function getAuthorNameAttribute()
    {
        return $this->author ? $this->author->name : 'Администратор';
    }

    public function getAuthorInfoAttribute()
    {
        if (!$this->author) {
            return [
                'name' => 'Администратор',
                'email' => null,
                'avatar' => null,
                'initials' => 'А'
            ];
        }
        
        return [
            'name' => $this->author->name,
            'email' => $this->author->email,
            'avatar' => $this->author->avatar,
            'initials' => strtoupper(substr($this->author->name, 0, 1))
        ];
    }

    public function getStatusAttribute()
    {
        if (!$this->is_published) {
            return 'Черновик';
        }
        
        if ($this->published_at && $this->published_at > now()) {
            return 'Запланировано';
        }
        
        return 'Опубликовано';
    }

    public function getStatusColorAttribute()
    {
        if (!$this->is_published) {
            return 'yellow';
        }
        
        if ($this->published_at && $this->published_at > now()) {
            return 'blue';
        }
        
        return 'green';
    }

    public function getSmartDateAttribute()
    {
        $now = now();
        $createdAt = $this->created_at;
        
        if ($createdAt->isToday()) {
            return 'Сегодня в ' . $createdAt->format('H:i');
        }
        
        if ($createdAt->isYesterday()) {
            return 'Вчера в ' . $createdAt->format('H:i');
        }
        
        $diffInDays = $createdAt->diffInDays($now);
        
        if ($diffInDays <= 7) {
            $days = (int) $diffInDays;
            return $days . ' ' . $this->getDayWord($days) . ' назад';
        }
        
        return $createdAt->format('d.m.Y в H:i');
    }

    public function getEditTimeAttribute()
    {
        if (!$this->is_edited) {
            return null;
        }
        
        $updatedAt = $this->updated_at;
        $now = now();
        
        if ($updatedAt->isToday()) {
            return 'Сегодня в ' . $updatedAt->format('H:i');
        }
        
        if ($updatedAt->isYesterday()) {
            return 'Вчера в ' . $updatedAt->format('H:i');
        }
        
        $diffInDays = $updatedAt->diffInDays($now);
        
        if ($diffInDays <= 7) {
            $days = (int) $diffInDays;
            return $days . ' ' . $this->getDayWord($days) . ' назад';
        }
        
        return $updatedAt->format('d.m.Y в H:i');
    }

    private function getDayWord($number)
    {
        $lastDigit = $number % 10;
        $lastTwoDigits = $number % 100;
        
        if ($lastTwoDigits >= 11 && $lastTwoDigits <= 14) {
            return 'дней';
        }
        
        switch ($lastDigit) {
            case 1:
                return 'день';
            case 2:
            case 3:
            case 4:
                return 'дня';
            default:
                return 'дней';
        }
    }

    // Методы для публикации
    public function publish()
    {
        $this->is_published = true;
        $this->published_at = now();
        return $this->save();
    }

    public function unpublish()
    {
        $this->is_published = false;
        return $this->save();
    }

    public function togglePublish()
    {
        $this->is_published = !$this->is_published;
        if ($this->is_published && !$this->published_at) {
            $this->published_at = now();
        }
        return $this->save();
    }

    public function isDraft()
    {
        return !$this->is_published;
    }

    public function isPublished()
    {
        return $this->is_published && $this->published_at && $this->published_at <= now();
    }
}