<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $table = 'pages';

    protected $fillable = [
        'slug', 'title', 'h1_title', 'content', 'preview_img', 'meta_tags', 'status', 'lang', 'description'
    ];
}
