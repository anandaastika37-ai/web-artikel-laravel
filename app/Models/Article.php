<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Article extends Model
{
    use HasFactory;
    protected $table = 'article';
    protected $fillable = [
        'user_id',
        'title',
        'body',
        'status',
        'category',
        'slug',
        'img',
        'created_at',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(ArticleLike::class);
    }

    public function saves()
    {
        return $this->hasMany(ArticleSave::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }
}
