<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestAnswer extends Model
{
    protected $fillable = [
        'user_id', 'test_id', 'question_id', 'selected_option'
    ];
}

