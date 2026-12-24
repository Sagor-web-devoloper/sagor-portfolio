<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ChatbotAnswer extends Model
{
    protected $fillable = ['keyword', 'answer', 'sort', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
