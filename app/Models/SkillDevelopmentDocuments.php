<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillDevelopmentDocuments extends Model
{
    use HasFactory;
    protected $table = 'skill_development_documents';
    protected $fillable = [
        'title',
        'description',
        'skill_id',
        'documents',
    ];

    protected $casts = [
        'skill_id' => 'array',
    ];

    public function skill()
    {
        return $this->belongsTo(SkillDevelopmentCourse::class, 'skill_id');
    }
}
