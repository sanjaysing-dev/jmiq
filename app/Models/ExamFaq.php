<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamFaq extends Model
{
    use HasFactory;
     protected $table = 'eaxm_faq';
    protected $fillable = [
        'exam_id',
        'question',
        'answer',
        'status'
    ];

    // Optional: relationship
    public function exam()
    {
        return $this->belongsTo(UpcomingExam::class, 'exam_id');
    }
}
