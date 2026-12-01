<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrivateCoursePayment extends Model
{
    protected $fillable = [
        'private_course_id',
        'amount',
        'paid_at',
        'payment_method',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'paid_at' => 'date',
        'amount' => 'decimal:2',
    ];

    public function course()
    {
        return $this->belongsTo(
            PrivateCourse::class,
            'private_course_id'
        );
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
