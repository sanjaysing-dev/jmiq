<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageQuestionOption extends Model
{
    use HasFactory;

    protected $table = 'manage_question_options';

    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct',
    ];

    public function question()
    {
        return $this->belongsTo(ManageQuestion::class, 'question_id');
    }
}
