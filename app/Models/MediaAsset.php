<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    use HasFactory;

    protected $fillable = ['file_name', 'file_path'];

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_media');
    }
}
