<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model
{
    protected $fillable = ['title', 'slug', 'icon', 'description', 'features', 'price_bdt', 'price_usd', 'sort', 'is_active'];
    protected $casts = ['features' => 'array', 'is_active' => 'boolean'];
}
