<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentNotification extends Model
{
    use HasFactory;
    
    protected $table = 'student_notification'; 

    protected $fillable = [
        'title',
        'description',
        'user_id',
        'status',
        'is_deleted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
