<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tranningmessagecareer extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "training_messagescareer";

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
