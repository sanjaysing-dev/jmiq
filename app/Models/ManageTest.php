<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageTest extends Model
{
    use HasFactory;
    // Custom table name
    protected $table = 'manage_tests';

    protected $fillable = [
        'name',
        'duration',
        'description',
        'category_id',
        'cutoff',
        'total_questions',

        'difficulty',
        'tags',
        'instructions',
        'created_by',
         'start_time',
         'end_time',
        
    ];


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->belongsToMany(
            ManageQuestion::class,          // related model
            'manage_test_questions',        // pivot table
            'test_id',                      // foreign key on pivot
            'question_id'                   // related key on pivot
        )->withPivot(['id','section_id','marks','order'])
         ->withTimestamps();
    }

    public function sections()
    {
        return $this->hasMany(ManageSection::class, 'test_id');
    }
    public function invitations()
    {
        return $this->hasMany(\App\Models\TestInvitation::class, 'test_id');
    }
    public function testQuestions()
{
    return $this->hasMany(ManageTestQuestion::class, 'test_id');
}

}
