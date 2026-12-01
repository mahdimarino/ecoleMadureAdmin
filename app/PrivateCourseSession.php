<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrivateCourseSession extends Model
{
    protected $fillable = [
        'private_course_id',
        'session_date',
        'duration_minutes',
        'teacher_id',
        'status',
        'course_type',
        'remarks',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function course()
    {
        return $this->belongsTo(
            PrivateCourse::class,
            'private_course_id'
        );
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
