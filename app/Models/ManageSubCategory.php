<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageSubCategory extends Model
{
    use HasFactory;
    protected $table = 'manage_sub_categories';

    protected $fillable = [
        'category_id',
        'name',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(ManageCategory::class, 'category_id');
    }
}
