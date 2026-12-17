<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpcomingupdateModel extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "upcoming_updates";

   protected $casts = [
        'image'          => 'array',
    ];

}
