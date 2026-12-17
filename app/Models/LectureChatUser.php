<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LectureChatUser extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "lecture_chat_users";

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function lecture()
{
    return $this->belongsTo(PreRecordedTranning::class,'lecture_id','id');
}



}
