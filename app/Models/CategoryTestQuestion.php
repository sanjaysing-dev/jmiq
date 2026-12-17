<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryTestQuestion extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "categorytest_questions";

    public function test()
    {
        return $this->belongsTo(CategoryTest::class, 'category_test_id', 'id');
    }

    
}
