<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestUserSuggestions extends Model
{
    use HasFactory;
    protected $table = 'test_user_suggestions';
    protected $fillable = [
        'test_id',
        'user_id',
        'suggestion',
        'result_category_id',
        'show_result',
    ];
}
