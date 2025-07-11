<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Photo extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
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


    Public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
