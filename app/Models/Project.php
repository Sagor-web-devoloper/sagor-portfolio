<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'summary', 'description', 'problem', 'process', 'solution', 'result', 'technologies', 'image', 'gallery', 'live_url', 'is_concept', 'is_featured', 'sort'];
    protected $casts = ['technologies' => 'array', 'gallery' => 'array', 'is_concept' => 'boolean', 'is_featured' => 'boolean'];
}
