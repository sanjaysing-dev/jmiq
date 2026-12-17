<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasedLecture extends Model
{
    use HasFactory;
    protected $guarded = [];
   protected $table = "purchased_lectures";
}
