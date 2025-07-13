<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Photo extends Model
{
    // use Softdeletes;
    use HasFactory;
    protected $fillable = [
        'album_id',
        'title',
        'description',
        'category',
        'image',
        'date'
    ];

    protected $casts=[
        'date'=>'date',
    ];

    protected $dates=[
        'date',
        'created_at',
        'updated_at'
    ];


    public function album()
    {
        return $this->belongsTo(Album::class);
    }
    
}
