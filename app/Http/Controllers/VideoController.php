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
        'embed_url' => 'required|url',
        'upload_date' => 'required|date',
    ]);

    // Extract YouTube ID from embed URL
    $videoId = $this->extractYouTubeId($validated['embed_url']);

    $video = Video::create([
        'embed_url' => $validated['embed_url'],
        'thumbnail' => $videoId ? "https://img.youtube.com/vi/{$videoId}/0.jpg" : null,
        'created_at' => $validated['upload_date'],
        'updated_at' => now(),
        'title_nepali' => $request->input('title_nepali', 'वीडियो'), // Default Nepali title
    ]);

    return redirect()->to('/admin-home/video-gallery')
                     ->with('success', 'Video added successfully!');
}

// Helper function to extract YouTube ID
private function extractYouTubeId($url)
{
    $pattern = '/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/';
    preg_match($pattern, $url, $matches);
    return isset($matches[2]) && strlen($matches[2]) === 11 ? $matches[2] : null;
}

    public function edit($id){
         $video=Video::find($id);
         return view('admin.edit',compact('video'));
    }


 public function update(Request $request, $id)
{
    // Validate the request
    $validated = $request->validate([
        'youtube_url' => 'required|url',
    ]);

    // Find the video to update
    $video = Video::findOrFail($id);

    // Extract YouTube ID for thumbnail generation
    $videoId = $this->extractYouTubeId($validated['youtube_url']);

    // Update the video
    $video->update([
        'youtube_url' => $validated['youtube_url'],
        'thumbnail' => $videoId ? "https://img.youtube.com/vi/{$videoId}/0.jpg" : null,
    ]);

    return redirect()->to('/admin-home/video-gallery')
                     ->with('success', 'Video updated successfully!');
}

// Helper function to extract YouTube ID


public function delete($id){
    $video=Video::find($id);
    try{
    $video->delete();
    
    return redirect()
    ->to('admin-home/video-gallery')
    ->with('success','Video deleted successfully');
    }
    catch(\Exception $e){
        \Log::error('Error deleting video:' .$e->getMessage());
        return back()
        ->with('error','Failed to delete video.pLease Try again');
    }
}



}
