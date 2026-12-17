<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageCategory extends Model
{
    use HasFactory;
    protected $table = 'manage_categories';

    // Mass assignment allow karne ke liye
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];
}
