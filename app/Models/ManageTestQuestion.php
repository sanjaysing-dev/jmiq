<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ManageTestQuestion extends Model
{       
     use HasFactory;

    protected $table = 'manage_test_questions';
    protected $fillable = ['test_id','question_id','section_id','marks','order'];

    public function question()
{
    return $this->belongsTo(\App\Models\ManageQuestion::class, 'question_id');
}

  public function test()
{
    return $this->belongsTo(ManageTest::class, 'test_id');
}



}
