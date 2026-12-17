<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SkillDevelopmentCourse;

class SkillCategory extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'status'];

    public function courses()
    {
        return $this->belongsToMany('SkillDevelopmentCourse');  
    }

}
