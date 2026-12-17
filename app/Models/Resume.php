<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $table = 'resume_templates';
    
    protected $fillable = ['name','type','content','image','status','necessary_jobseeker_profiles_fields', 'necessary_profile_meta_fields', 'additional_fields', 'show_graph','latest_structure','section_types','validation_rules'];
    
    protected $casts = [
    'section_types' => 'array', 
];
}