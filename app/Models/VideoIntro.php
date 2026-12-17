<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoIntro extends Model
{
    protected $fillable = ['user_id', 'video_path'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
