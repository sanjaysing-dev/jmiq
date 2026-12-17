<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpcomingExam extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'seo_title',
        'tagline',
        'test_date',
        'country',
        'exam_category_id',
        'overview',
        'how_to_prepare',
        'important_dates',
        'important_links',
        'image',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'meta_image',
        'image_media_id',
    ];

    protected $casts = [
        'image'      => 'array',
        'meta_image' => 'array',
    ];

    public function datacountry()
    {
        return $this->belongsTo(Country::class, 'country','id');
    }

    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'exam_category_id');
    }

    public function faqs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ExamFaq::class,'exam_id');
    }
}
