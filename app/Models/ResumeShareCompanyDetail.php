<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeShareCompanyDetail extends Model
{
    use HasFactory;
    
    protected $table = 'resume_share_company_details';

    protected $fillable = [
        'company_name',
        'phone',
        'email',
        'website',
        'linkedIn',
        'address',
        'address2',
        'country',
        'city',
        'state',
        'pincode',
        'other_information',
    ];
}
