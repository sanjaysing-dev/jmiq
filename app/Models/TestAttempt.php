<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'test_id',
        'start_time',
        'end_time',
        'is_submitted',
        'submitted_at',
        'auto_submitted',
        'total_attempted',
        'score',
    ];
}
