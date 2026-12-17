<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionModule extends Model
{
    protected $table = 'subscription_module';

    protected $fillable = [
    'module_name',
    'description',
    'image',
    'price_inr',
    'price_usd',
    'start_date',
    'end_date',
    'course_id'
    ];
}
