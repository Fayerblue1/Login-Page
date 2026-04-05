<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'is_completed',
        'student_id',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
