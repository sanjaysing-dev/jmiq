<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'audience',
        'starts_at',
        'ends_at',
        'course_id',
    ];

    protected $dates = ['starts_at', 'ends_at'];

    public function cdata()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'test_id');
    }

    public function sections()
    {
        return $this->hasMany(TestSection::class, 'test_id')->orderBy('order');
    }

    public function attempts()
    {
        return $this->hasMany(\App\Models\Testattempts::class, 'test_id');
    }

}
