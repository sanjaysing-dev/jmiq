<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SkillCategory;

class SkillDevelopmentCourse extends Model
{
    protected $fillable = [
    'title',
    'slug',
    'video_url',
    'description',
    'category',
    'video_type',
    ];

    protected $casts = [
        'category' => 'array', // so Laravel treats it as an array
    ];


    public function getCategoryTitles()
    {
        if (!$this->category || !is_array($this->category)) {
            return [];
        }

        return SkillCategory::whereIn('id', $this->category)->pluck('title')->toArray();
    }

}
