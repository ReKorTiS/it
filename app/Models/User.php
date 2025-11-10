<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['first_name', 'last_name', 'email', 'password', 'role'];
    protected $hidden = ['password'];

    const ROLE_CLIENT = 'client';
    const ROLE_OPERATOR = 'operator';
}
