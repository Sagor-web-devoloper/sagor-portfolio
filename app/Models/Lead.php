<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lead extends Model
{
    protected $fillable = ['type', 'name', 'email', 'phone', 'data', 'is_read'];
    protected $casts = ['data' => 'array', 'is_read' => 'boolean'];
}
