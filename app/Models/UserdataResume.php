<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserdataResume extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "resumeusersdata";

    public function getProfilePicAttribute(): string
    {
        return arrayCheck('image_40x40', $this->images) && is_file_exists($this->images['image_40x40'], $this->images['storage']) ?
        get_media($this->images['image_40x40'], $this->images['storage']) : static_asset('images/default/user32x32.jpg');
    }

   
    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class);
    }


    public function state(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function city(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(City::class);
    }


    public function jobseeker()
    {
        return $this->hasOne(JobseekerProfile::class, 'user_id', 'user_id');
    }

    
    public function profile_meta()
    {
        return $this->hasOne(ProfileMeta::class, 'user_id', 'user_id');
    }

      

}
