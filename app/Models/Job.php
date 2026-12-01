<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    //
     protected $fillable = [
        'user_id',
        'title',
        'category',
        'job_type',
        'experience',
        'salary',
        'location',
        'vacancy',
        'benefits',
        'qualification',
        'description',
        'keywords',
        'company_name',
        'company_location',
        'website',
        'status',
    ];

 public function savedJobs()
    {
        return $this->hasMany(SavedJob::class);
    }

    // A job can have many applicants
      public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_id');
    }

}
