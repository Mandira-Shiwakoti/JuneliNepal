<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'videos';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'embed_url',
        'thumbnail',
        
        'title_nepali'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the YouTube video ID from embed URL
     *
     * @return string|null
     */
    public function getYoutubeIdAttribute()
    {
        if (str_contains($this->embed_url, 'youtube.com')) {
            preg_match(
                '/^.*(?:youtu.be\/|v\/|e\/|u\/\w+\/|embed\/|v=)([^#\&\?]*).*/',
                $this->embed_url,
                $matches
            );
            return $matches[1] ?? null;
        }
        return null;
    }

    /**
     * Get the proper thumbnail URL
     *
     * @return string
     */
    public function getThumbnailUrlAttribute()
    {
        // If thumbnail is already set, return it
        if ($this->thumbnail) {
            return $this->thumbnail;
        }

        // Generate YouTube thumbnail if we have a YouTube URL
        if ($this->youtube_id) {
            return "https://img.youtube.com/vi/{$this->youtube_id}/0.jpg";
        }

        // Fallback to a placeholder
        return asset('images/video-placeholder.jpg');
    }
}
