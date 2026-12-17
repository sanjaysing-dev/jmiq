<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillDevelopmentFaq extends Model
{
    use HasFactory;
    protected $table = 'skill_development_faq';
    protected $fillable = [
        'faq_title',
        'faq_description',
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
