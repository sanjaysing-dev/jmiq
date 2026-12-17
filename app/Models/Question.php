<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    protected $fillable = ['section_id', 'type', 'question', 'options', 'correct_answer'];

    protected $casts = [
        'options' => 'array', // decode/encode JSON automatically
    ];

    public function testd()
    {
        return $this->belongsTo(Test::class,'test_id');
    }

    public function userAnswer() {
    return $this->hasOne(UserAnswer::class)->where('user_id', auth()->id());
}
}
