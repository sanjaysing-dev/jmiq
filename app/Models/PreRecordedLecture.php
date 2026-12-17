<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreRecordedLecture extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "pre_recorded_lectures";

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
