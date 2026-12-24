<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BlogPost extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'body', 'category', 'tags', 'image', 'meta_title', 'meta_description', 'focus_keyword', 'is_published', 'published_at'];
    protected $casts = ['tags' => 'array', 'is_published' => 'boolean', 'published_at' => 'datetime'];

    public function scopePublished($q) { return $q->where('is_published', true)->where(fn($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now())); }
}
