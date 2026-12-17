<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    protected $fillable = ['class_subject_id','classroom_id','name'];


    public function questionAnswers()
{
    return $this->belongsToMany(QuestionAnswer::class, 'question_answer_topic');
}

public function classroom()
{
    return $this->belongsTo(Classroom::class, 'classroom_id');
}

public function subject()
{
    return $this->belongsTo(ClassSubject::class, 'class_subject_id');
}
}
