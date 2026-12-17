<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInterview extends Model
{
    use HasFactory;
     protected $guarded = [];
    protected $table = 'interviews';

    public function job()
    {
        return $this->belongsTo(JobPost::class,'job_id');
    }
    
    public function feedback()
    {
        return $this->hasOne(FeedbackInterview::class, 'room_id', 'room_id');
    }

    
}
