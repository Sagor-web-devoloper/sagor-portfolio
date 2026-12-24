<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PortalFile extends Model
{
    protected $fillable = ['client_project_id', 'name', 'path'];
    protected $casts = [];

    public function clientProject() { return $this->belongsTo(ClientProject::class); }
}
