<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageTestCategory extends Model
{
    use HasFactory;
    protected $table = 'manage_test_category';
    protected $fillable = [
        'name',
        'description',
    ];
}
