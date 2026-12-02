<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'job_title_ar',
        'job_title_en',
        'bio_ar',
        'bio_en',
        'cv_file',
        'github_url',
        'linkedin_url',
        'email',
    ];
}
