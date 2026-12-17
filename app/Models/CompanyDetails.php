<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyDetails extends Model
{
    use HasFactory;
    protected $table = 'company_details';
    protected $fillable = [
        'user_id',
        'company_name',
        'industry',
        'number_of_employees',
        'designation',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

}
