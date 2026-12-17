<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testresultanswers extends Model
{
      protected $guarded = [];
      protected $table   = "test_result_answers";

      public function question()
    {
        return $this->belongsTo(CategoryTestQuestion::class, 'question_id');
    }

    public function achievestudent()
    {
        return $this->belongsTo(AchieveStudent::class);
    }

    public function categoryTest()
{
    return $this->belongsTo(CategoryTest::class, 'category_test_id');
}
}
