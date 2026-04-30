<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = ['student_id', 'type', 'message', 'alert_date'];
    protected $casts    = ['alert_date' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Label لكل نوع
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'danger'  => 'تحذير',
            'warning' => 'تنبيه',
            'info'    => 'معلومة',
            default   => $this->type,
        };
    }
}