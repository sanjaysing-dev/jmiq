<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackInterview extends Model
{
    use HasFactory;
    protected $table = 'feedback_interviews';
     protected $guarded = [];

    // who submitted the feedback (jobseeker/employer user)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // helper accessor for formatted created time (optional)
    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at ? $this->created_at->format('Y-m-d H:i') : null;
    }
}
