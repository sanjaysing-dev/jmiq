<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreRecordedTranning extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "pre_recorded_tranning";

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'training_participants', 'training_id', 'user_id');
    }

    public function messages()
    {
        return $this->hasMany(Tranningmessage::class, 'training_id');
    }

}
