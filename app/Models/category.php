<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Photo;

class category extends Model
{
    use HasFactory;
    protected $fillable = [
        'title'
    ];



    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function latestPhoto(){
        return $this->hasOne(photo::class)->latest();
    }
    
}
