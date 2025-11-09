<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class studests extends Model
{
    protected $fillable  = ['first_name', 'last_name','gender','age', 'department', 'contact', 'address'];
}
