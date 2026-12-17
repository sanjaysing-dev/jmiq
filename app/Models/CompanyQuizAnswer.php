<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyQuizAnswer extends Model
{
    use HasFactory;
    protected $table = 'company_quiz_answers';

    protected $fillable = [
        'user_id',
        'quiz_id',
        'question_id',
        'answer',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quiz()
    {
        return $this->belongsTo(CompanyQuiz::class, 'quiz_id');
    }

    public function question()
    {
        return $this->belongsTo(CompanyQuizQuestion::class, 'question_id');
    }
}
