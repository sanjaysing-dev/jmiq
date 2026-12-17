<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function job()
    {
        return $this->belongsTo(JobPost::class);
    }

    public function interview()
    {
        return $this->hasOne(CompanyInterview::class,'application_id');
    }

    public function querydata()
    {
        return $this->hasMany(Interviewquery::class, 'job_id', 'job_id');
    }

    public function reschedule()
    {
        return $this->hasOne(RescheduleRequest::class, 'job_id', 'job_id');
    }

    public function interviewconfirm()
    {
        return $this->hasOne(InterviewConfirmation::class, 'job_id', 'job_id');
    }

    public function telreschedule()
    {
        return $this->hasOne(Telinterviewrescedule::class, 'job_id', 'job_id');
    }
    public function feedbackInterview()
    {
        return $this->hasOne(FeedbackInterview::class, 'room_id', 'room_id');
    }

}
