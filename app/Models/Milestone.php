<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Milestone extends Model
{
    protected $fillable = ['client_project_id', 'title', 'is_done', 'sort'];
    protected $casts = ['is_done' => 'boolean'];

    public function clientProject() { return $this->belongsTo(ClientProject::class); }
}
