<?php

namespace App\Models;
use SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $fillable = [
        'sitename',
        'site_link',
        'site_logo',
        'email',
        'phone_number'
    ];

    public function getLogoUrlAttribute(){
        return asset('storage/'.$this->site_logo);
    }
}

