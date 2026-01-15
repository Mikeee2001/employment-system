<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class companyDetails extends Model
{
    protected $table = 'company_details';

    protected $fillable = [
        'company_name',
        'address',
        'description',
        'company_logo',
        'employer_id',
    ];
}
