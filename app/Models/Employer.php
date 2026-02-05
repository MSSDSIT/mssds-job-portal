<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    protected $fillable = [
    'company_name',
    'contact_person',
    'email',
    'phone',
    'empanelment_id',
    'document',
    'status',
    'password'
];

}
