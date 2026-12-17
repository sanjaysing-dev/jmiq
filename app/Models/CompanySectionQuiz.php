<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySectionQuiz extends Model
{
    use HasFactory;
    protected $table = 'company_quiz_section';
    protected $fillable = [
        'quiz_id',
        'title',
        'duration',
        'order',
        'question_count',
    ];

    public function questions()
    {
        return $this->hasMany(CompanyQuizQuestion::class, 'section_id');
    }
}
