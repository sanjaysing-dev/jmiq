<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AchieveStudent extends Model
{
    use HasFactory;

    protected $table = 'achieve_students';
    protected $guarded = [];

    /**
     * Fields stored as JSON (arrays)
     */
   protected $casts = [
    'favorite_subjects' => 'array',
    'interested_subject' => 'array',
    'subject_hours' => 'array',
    'known_languages' => 'array',
    'favorite_sport' => 'array',
    'sport_hours' => 'array',
    'hobbies' => 'array',
    'hobby_hours' => 'array',
    'career_target' => 'array',
     'least_favorite_subjects' => 'array',
    'learning_modes' => 'array',
];

    
}
