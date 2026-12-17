<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserQuizAttempts extends Model
{
    use HasFactory;

    protected $table = 'user_quiz_attempts';

    protected $fillable = [
        'user_id',
        'quiz_id',
        'course_id',
        'started_at',
        'ended_at',
        'submitted',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quiz()
    {
        return $this->belongsTo(CompanyQuiz::class, 'quiz_id');
    }

}
