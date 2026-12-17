<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionAnswer extends Model
{
    use HasFactory;

    protected $fillable = ['question', 'answer', 'keywords','slug'];

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'question_answer_classroom');
    }

    public function subjects()
    {
        return $this->belongsToMany(ClassSubject::class, 'question_answer_subject');
    }

   public function topics()
{
    return $this->belongsToMany(Topic::class, 'question_answer_topic');
}

}
