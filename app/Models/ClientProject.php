<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ClientProject extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'progress', 'status'];
    protected $casts = [];

    public function user() { return $this->belongsTo(User::class); }
    public function milestones() { return $this->hasMany(Milestone::class)->orderBy('sort'); }
    public function files() { return $this->hasMany(PortalFile::class); }
    public function messages() { return $this->hasMany(PortalMessage::class)->latest(); }
}
