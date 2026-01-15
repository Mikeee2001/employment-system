<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jobApplications extends Model
{
    protected $table = 'job_applications';

    protected $fillable = [

        'status',
        'applied_at',
        'job_id',
        'jobseeker_id',

    ];
}
