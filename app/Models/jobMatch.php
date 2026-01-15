<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jobMatch extends Model
{
    protected $table = 'job_match';

    protected $fillable =
    [
        'job_location',
        'location_matches',
        'salary_matches',
        'employment_type_matches',
        'total_matches',
        'jobseeker_id',
        'job_post_id',
    ];
}
