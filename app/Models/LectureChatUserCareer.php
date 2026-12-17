<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LectureChatUserCareer extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "lecture_careerchat_users";

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function lecture()
{
    return $this->belongsTo(CareerLanguageTraining::class,'lecture_id','id');
}



}
