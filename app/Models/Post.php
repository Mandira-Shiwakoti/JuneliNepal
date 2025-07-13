<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Post extends Model
{
    protected $fillable=[
        'title',
        'description',
        'category_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'date',
        'is_draft'
    ];
    protected $casts=[
        'date' =>'datetime',
        'is_draft' =>'boolean'
    ];

    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
