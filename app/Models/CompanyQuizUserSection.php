<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyQuizUserSection extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "company_quiz_user_sections";

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quiz()
    {
        return $this->belongsTo(CompanyQuiz::class);
    }

    public function section()
    {
        return $this->belongsTo(CompanySectionQuiz::class);
    }

    protected $casts = [
        'started_at' => 'datetime',
        'ends_at'    => 'datetime',
        'submitted_at' => 'datetime',
    ];
    
}
