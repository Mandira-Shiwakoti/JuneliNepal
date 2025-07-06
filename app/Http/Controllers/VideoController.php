<?php

namespace App\Http\Controllers;

use App\Models\Video;

use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(){
        $videos=Video::latest()->get();
        return view('admin.videoGallery',compact('videos'));
    }
    public function add(){
        return view('admin.addVideo');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'youtube_url' => 'required|url',
        ]);

        // Extract YouTube ID for thumbnail generation
        $videoId = (new Video())->extractYouTubeId($validated['youtube_url']);

        $video = Video::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'path' => $validated['youtube_url'],
            'thumbnail' => $videoId ? "https://img.youtube.com/vi/{$videoId}/0.jpg" : null,
            'duration'=>0,
            // Duration would need to be fetched via YouTube API in a real application
        ]);

        return redirect()->route('videos.index')
                         ->with('success', 'Video added successfully!');
    }
}
