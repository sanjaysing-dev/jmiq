<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_id',
        'email',
        'name',
        'token',
        'status',
        'sent_at',
    ];

    // relation with test
    public function test()
    {
        return $this->belongsTo(ManageTest::class, 'test_id');
    }
}
