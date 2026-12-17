<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillDevelopmentQuery extends Model
{
    use HasFactory;
    protected $table = 'skill_development_query';
    protected $fillable = [
        'user_id',
        'skill_id',
        'query',
    ];
}
