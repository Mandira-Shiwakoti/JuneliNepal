<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class team extends Model
{
       protected $fillable = [
        'name',
        'address',
        'email',
        'contact',
        'image',
        'facebook_link'
       ];

       protected $casts=[
        'email_verified_at' =>'datetime',
       ];
}
