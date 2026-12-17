<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interviewquery extends Model
{
    use HasFactory;
     protected $table = 'submitqueryjob';
     protected $guarded = [];

     public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}


}
