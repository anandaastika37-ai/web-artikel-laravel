<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['fullname', 'email', 'password', 'bio', 'website', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'fullname',
        'username',
        'email',
        'age',
        'password',
        'bio',
        'website',
        'avatar',
    ];

    protected $appends = ['avatar_url'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function articleLikes()
    {
        return $this->hasMany(ArticleLike::class);
    }

    public function articleSaves()
    {
        return $this->hasMany(ArticleSave::class);
    }

    /**
     * URL publik ke foto avatar.
     *
     * Avatar sudah disimpan sebagai secure_url
     * dari Cloudinary di database.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ?: null;
    }
}
