<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PortalMessage extends Model
{
    protected $fillable = ['client_project_id', 'user_id', 'body'];
    protected $casts = [];

    public function clientProject() { return $this->belongsTo(ClientProject::class); }
    public function user() { return $this->belongsTo(User::class); }
}
