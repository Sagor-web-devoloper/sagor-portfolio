<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PricingPlan extends Model
{
    protected $fillable = ['name', 'price_bdt', 'price_usd', 'period', 'features', 'is_popular', 'sort'];
    protected $casts = ['features' => 'array', 'is_popular' => 'boolean'];
}
