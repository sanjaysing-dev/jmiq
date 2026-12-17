<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryTest extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "category-tests";

    public function questions()
    {
        return $this->hasMany(CategoryTestQuestion::class, 'category_test_id', 'id');
    }

    public function categorydata()
{
    return $this->belongsTo(CategoryAllTest::class, 'category', 'id');
}

}
