<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jobPosts extends Model
{
    protected $table = 'job_posts';

    protected $fillable = [
        'title',
        'description',
        'location',
        'salary_min',
        'salary_max',
        'employment_type',
        'date_posted',
        'company_id',
    ];
}
