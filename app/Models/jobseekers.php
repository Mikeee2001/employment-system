<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jobseekers extends Model
{
    protected $table = 'jobseekers';

    protected $fillable = [

        'address',
        'application_letter',
        'resume',
        'salary_min',
        'salary_max',
        'role_as',
        'user_id',

    ];
}

