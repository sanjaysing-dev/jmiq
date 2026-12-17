<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyQuizQuestion extends Model
{
    use HasFactory;
    protected $table = 'company_quiz_questions';
    protected $fillable = [
        'section_id',
        'type',
        'question',
        'options',
        'correct_answer',
    ];

    public function answers()
    {
        return $this->hasMany(CompanyQuizAnswer::class, 'question_id');
    }

    public function userAnswer()
    {
        return $this->hasOne(CompanyQuizAnswer::class, 'question_id')
                    ->where('user_id', auth()->id());
    }
}
