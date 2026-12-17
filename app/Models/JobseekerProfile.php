<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobseekerProfile extends Model
{
     protected $table = 'jobseeker_profiles';
    protected $fillable = [
        'user_id','highest_qualification', 'graduation_year', 'university', 'specialization', 'employment_status',
        'work_experience', 'current_job_title', 'current_company', 'preferred_job_roles', 'preferred_industry',
        'preferred_locations', 'key_skills', 'skills_with_rating','languages_known', 'certifications', 'resume_path',
        'willing_to_relocate', 'notice_period', 'expected_salary','video_path','resumeid',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}