<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'project_id', 'status', 'position'];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
