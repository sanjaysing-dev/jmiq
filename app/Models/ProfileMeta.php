<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileMeta extends Model
{
    use HasFactory;

    protected $table = 'profile_meta';
    
    protected $fillable = ['user_id','introduction','project','social_links','job_type','nature_of_job','preferred_shift','current_city','current_salary','profile_summary','current_industry','current_department','joining_date','current_experience','previous_experience','education_detail','hobbies','activities','disability_status','career_break','language_known','portfolio','reference','additional_fields','signature','background_image','resumeid'];
    public function user()
    {
        return $this->belongsTo(User::class);
    } 
    
}