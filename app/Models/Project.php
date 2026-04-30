<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'student_id', 'progress', 'last_updated'];
    protected $casts    = ['last_updated' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
