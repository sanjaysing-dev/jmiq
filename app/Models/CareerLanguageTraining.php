<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerLanguageTraining extends Model
{
    protected $table = 'career_language_training';

    protected $fillable = [
    'title',
    'slug',
    'video_path',
    'description',
    'video_type',
    ];
}
