<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class companyRatings extends Model
{
    protected $table = 'company_ratings';

    protected $fillable = [
        'rating',
        'review',
        'company_id',
        'jobseeker_id',
    ];
}
