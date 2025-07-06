<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{

    use HasFactory;
    protected $fillable=[
        'title',
        'description',
        'path',
        'thumbnail',
        'duration',
        
    ];
public function getEmbedUrlAttribute()
    {
        if (str_contains($this->path, 'youtube.com') || str_contains($this->path, 'youtu.be')) {
            $videoId = $this->extractYouTubeId($this->path);
            return "https://www.youtube.com/embed/{$videoId}";
        }
        return $this->path;
    }



    public static function extractYouTubeId($url)
    {
        $pattern = '/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/';
        preg_match($pattern, $url, $matches);
        return ($matches && strlen($matches[2]) === 11) ? $matches[2] : null;
    }

     public function getThumbnailUrlAttribute()
    {
        if (str_contains($this->path, 'youtube.com') || str_contains($this->path, 'youtu.be')) {
            $videoId = $this->extractYouTubeId($this->path);
            return "https://img.youtube.com/vi/{$videoId}/0.jpg";
        }
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    public function getFormattedDurationAttribute()
    {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}
