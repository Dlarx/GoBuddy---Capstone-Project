<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminProfile extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];
}
