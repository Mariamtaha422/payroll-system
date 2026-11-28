<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class systemUser extends Model
{
    protected $fillable = [
        'fullName',
        'loginName',
        'password',
        'role',
        'token',
    ];
}