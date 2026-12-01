<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'image',
        'designation',
        'mobile',
        'location',
        'bio',
        'skills',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
   
public function jobApplications()
{
    return $this->hasMany(JobApplication::class, 'user_id');
}

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}