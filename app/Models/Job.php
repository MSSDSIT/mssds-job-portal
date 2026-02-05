<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
        'employer_id',
        'title',
        'sector',
        'location',
        'salary',
        'last_date',
        'description'
    ];

    public function applications()
    {
        return $this->hasMany(\App\Models\Application::class);
    }

}
