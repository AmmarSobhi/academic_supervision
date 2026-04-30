<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'university_id', 'major', 'academic_plan', 'status', 'supervisor_id'];

    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}
