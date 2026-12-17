<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillDevelopmentDiscussion extends Model
{
    use HasFactory;
    protected $table = 'skill_development_discussion';
    protected $fillable = [
        'question',
        'answer',
        'skill_id',
    ];

    protected $casts = [
        'skill_id' => 'array',
    ];

    public function skill()
    {
        return $this->belongsTo(SkillDevelopmentCourse::class, 'skill_id');
    }
}
