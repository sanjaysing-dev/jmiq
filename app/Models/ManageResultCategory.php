<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageResultCategory extends Model
{
    use HasFactory;
    protected $table = 'manage_result_category';
    protected $fillable = [
        'name',
        'description',
    ];
}
