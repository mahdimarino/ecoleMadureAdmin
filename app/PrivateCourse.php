<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PrivateCourse extends Model
{
    protected $fillable = [
        'student_id',
        'teacher_id',
        'subject',
        'description',
        'pricing_type',
        'total_price',
        'hourly_rate',
        'start_date',
        'end_date',
        'status',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_price' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sessions()
    {
        return $this->hasMany(
            PrivateCourseSession::class,
            'private_course_id'
        )->orderBy('session_date', 'desc');
    }

    public function payments()
    {
        return $this->hasMany(
            PrivateCoursePayment::class,
            'private_course_id'
        )->orderBy('paid_at', 'desc');
    }

    public function getCompletedHoursAttribute()
    {
        $minutes = $this->sessions()
            ->where('status', 'completed')
            ->sum('duration_minutes');

        return round($minutes / 60, 2);
    }

    public function getCourseCostAttribute()
    {
        if ($this->pricing_type === 'fixed') {
            return (float) $this->total_price;
        }

        return round(
            $this->completed_hours * (float) $this->hourly_rate,
            2
        );
    }

    public function getTotalPaidAttribute()
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getRemainingBalanceAttribute()
    {
        return round(
            $this->course_cost - $this->total_paid,
            2
        );
    }
}
