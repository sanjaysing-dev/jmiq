<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSubscription extends Model
{
    use HasFactory;

    protected $table = 'tution_class_subscriptions';

    protected $fillable = [
        'user_id',
        'tution_class_id',
        'prefered_date',
        'prefered_slot',
        'payment_method',
        'amount_paid',
        'wallet_used',
        'currency',
        'order_id',
        'payment_status',
        'payment_id',
        'payment_response',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function tutionClass()
    {
        return $this->belongsTo(TutionClass::class, 'tution_class_id');
    }
}
