<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SharedPassword extends Model
{
    //

    protected $fillable = ['password','link_key', 'call', 'threshold', 'time_valid'];

}
