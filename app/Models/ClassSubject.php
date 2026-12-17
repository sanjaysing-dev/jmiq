<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSubject extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    protected static function booted()
    {
        static::saving(function ($subject) {
            $subject->name = ucwords(strtolower($subject->name));
        });
    }

public function topic()
{
    return $this->hasOne(Topic::class, 'class_subject_id', 'id');
}



}
