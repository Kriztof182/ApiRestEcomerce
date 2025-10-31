<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserHasRole extends Model
{
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'rol_id',
    ];
}
