<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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


    public function user(){
        return $this->belongsTo(User::class);
    }
}
