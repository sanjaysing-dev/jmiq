<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyQuizInvitation extends Model
{
    use HasFactory;
    protected $table = 'company_quiz_invitation';
    protected $fillable = [
        'user_id',
        'company_id',
        'sent_invitation',
        'quiz_id',
        'sent_invitation_date',
    ];

    protected $casts = [
     'test_start_date' => 'datetime',
     'test_expire_date' => 'datetime',
    ];
    
}
