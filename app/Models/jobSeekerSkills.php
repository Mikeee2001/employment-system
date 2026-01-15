<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jobSeekerSkills extends Model
{
    protected $table = 'jobseeker_skills';

    protected $fillable = [
        
        'jobseeker_id',
        'skill_id',

    ];
}
