<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageSection extends Model
{
    use HasFactory;

    protected $table = 'manage_test_sections'; 

    protected $fillable = ['test_id', 'name'];

    public function test()
    {
        return $this->belongsTo(ManageTest::class, 'test_id');
    }
    public function questions()
    {
        return $this->hasMany(\App\Models\ManageTestQuestion::class, 'section_id');
    }

    
}
