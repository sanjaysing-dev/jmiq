<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestSection extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table   = "testsections";

    public function test()
    {
        return $this->belongsTo(Test::class, 'test_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'section_id');
    }

}
