<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutionClass extends Model
{
    use HasFactory;

    // Table name (optional if following Laravel convention)
    protected $table = 'tution_classes';

    // Fillable fields for mass assignment
    protected $fillable = [
        'class_id',
        'subject_id',
        'topic_title',
        'topic_description',
        'topic_duration',
        'topic_tags',
        'topic_image',
        'price_inr',
        'price_usd',
        'room_id',
        'booking_slots',
        'meeting_method',
        'meeting_link',
        'meeting_id',
        'meeting_password',
    ];

    // Cast datetime fields to Carbon instances
    protected $casts = [
        'topic_tags' => 'array',
        'booking_slots' => 'array',
        'price_inr'     => 'float',
        'price_usd'     => 'float',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    
}
