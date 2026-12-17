<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecture extends Model
{
    protected $fillable = [
        'course_id', 'title', 'scheduled_at',
        'meeting_method', 'meeting_link',
        'meeting_id', 'meeting_password', 'description',
        'start_date', 'end_date', 'price_inr', 'price_usd',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'price_inr' => 'float',
        'price_usd' => 'float',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
