<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestUserSection extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table   = "test_user_sections";

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function section()
    {
        return $this->belongsTo(TestSection::class);
    }

    protected $casts = [
        'started_at' => 'datetime',
        'ends_at'    => 'datetime',
        'submitted_at' => 'datetime',
    ];

}
