<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Testimonial extends Model
{
    protected $fillable = ['name', 'role', 'company', 'quote', 'rating', 'is_sample', 'is_active'];
    protected $casts = ['is_sample' => 'boolean', 'is_active' => 'boolean'];
}
