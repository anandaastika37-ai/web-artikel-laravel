<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    protected $table = 'article';
    protected $fillable = ['title' , 'body' , 'autor' , 'status' , 'category' , 'slug' , 'img' , 'created_at'];
}
