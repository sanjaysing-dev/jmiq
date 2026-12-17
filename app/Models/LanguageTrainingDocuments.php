<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LanguageTrainingDocuments extends Model
{
    use HasFactory;
    protected $table = 'language_training_documents';
    protected $fillable = [
        'title',
        'description',
        'documents',
    ];
}
