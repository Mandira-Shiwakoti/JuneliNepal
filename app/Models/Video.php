<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    protected $fillable=[
        'title',
        'description',
        'path',
        'thumbnail',
        'duration'
    ];
public function getVideoUrlAttribute(){
    return Storage::url($this->path);
}


public function getThumbnailUrlAttribute(){
    return $this->thumbnail ? Storage::url($this->thumbnail):null;
}
}
