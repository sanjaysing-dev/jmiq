<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCoursePlan extends Model
{
    protected $fillable = [
        'interval',
        'course_id',
        'plan_id',
        'price',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class); 
    }
}
