<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyQuiz extends Model
{
    use HasFactory;
    protected $table = 'company_quiz';
    protected $fillable = [
        'company_id',
        'title',
        'description',
        'audience',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    public function sections()
    {
        return $this->hasMany(CompanySectionQuiz::class, 'quiz_id')->orderBy('order');
    }
}
