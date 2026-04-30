<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Supervisor extends Model
{
    protected $fillable = ['name', 'department', 'students_count'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
