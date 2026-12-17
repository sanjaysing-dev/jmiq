<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationBadge extends Model
{
    use HasFactory;
    protected $table = 'notification_badges';
    protected $fillable = ['user_id', 'module_name', 'module_id'];
}
