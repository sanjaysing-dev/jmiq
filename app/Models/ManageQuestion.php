<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageQuestion extends Model
{
    use HasFactory;

    protected $table = 'manage_questions';

    protected $fillable = [
        'category_id',
        'sub_category_id',
        'question_text',
        'title',
        'difficulty',
        'type',
        'marks',
        'time_limit',
        'created_by',
        'technology_ids',
        'tags',
    ];
     public function tests()
        {
            return $this->belongsToMany(\App\Models\ManageTest::class, 'manage_test_questions', 'question_id', 'test_id')
                        ->withPivot(['id','section_id','marks','order'])
                        ->withTimestamps();
        }

    public function options()
        {
            return $this->hasMany(\App\Models\ManageQuestionOption::class, 'question_id');
        }

    public function category()
        {
            return $this->belongsTo(\App\Models\ManageCategory::class, 'category_id');
        }
    public function testQuestions()
{
    return $this->hasMany(ManageTestQuestion::class, 'question_id');
}
   
protected $casts = [
    'technology_ids' => 'array',
    'tags' => 'array', 
];


}
