<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'service_id',
        'faculty_id',
        'department_id',
        'faculty_snapshot',
        'department_snapshot',
        'amount',
        'quantity',
        'total_amount',
        'reference_number',
        'notes',
        'payment_method',
        'academic_year',
        'program',
        'user_category',
        'payment_date',
        'status',
        'refund_status',
        'refund_reason',
        'refunded_amount',
        'fulfillment_status',
        'started_at',
        'completed_at',
        'fulfillment_cancelled_at',
        'rating',
        'rating_comment',
        'rated_at',
    ];

    protected $casts = [
        'payment_date'             => 'datetime',
        'started_at'               => 'datetime',
        'completed_at'             => 'datetime',
        'fulfillment_cancelled_at' => 'datetime',
        'rated_at'                 => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(PaymentAttempt::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(PaymentStatusHistory::class)->orderBy('created_at');
    }

    /**
     * Can this payment be rated by the student?
     */
    public function canBeRated(): bool
    {
        return $this->status === 'paid'
            && $this->fulfillment_status === 'completed'
            && is_null($this->rated_at);
    }
}
