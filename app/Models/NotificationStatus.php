<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationStatus extends Model
{
    use HasFactory;
    protected $table = 'notification_status';
    protected $fillable = ['user_id','notification_id','notification_type','is_deleted','is_read'];
}
