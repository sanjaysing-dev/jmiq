<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestFeedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'test_id',
        'q1',
        'q2',
        'q3',
        'comments',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
