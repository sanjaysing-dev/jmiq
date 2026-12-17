<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LectureSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lecture_id',
        'course_id',
        'preferred_date',
        'payment_method',
        'amount_paid',
        'wallet_used',
        'currency',
        'order_id',
        'payment_status',
        'payment_id',
        'payment_response',
    ];

    // Relationships (Optional)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}

