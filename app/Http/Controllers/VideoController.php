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

        return redirect()->to('/admin-home/video-gallery')
                         ->with('success', 'Video added successfully!');
    }

    public function edit($id){
         $video=Video::find($id);
         return view('admin.edit',compact('video'));
    }


    public function update(Request $request, $id)
{
    // Validate the request
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'youtube_url' => 'required|url',
    ]);

    try {
        // Find the video
        $video = Video::findOrFail($id);
        
        // Update the video
        $video->update([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'youtube_url' => $validatedData['youtube_url'],
        ]);

        // Redirect with success message
        return redirect()->to('/admin-home/video-gallery')
                       ->with('success', 'Video updated successfully!');
        
    } catch (\Exception $e) {
        // Log the error
        \Log::error('Error updating video: ' . $e->getMessage());
        
        // Redirect back with error message
        return back()->withInput()
                   ->with('error', 'Error updating video. Please try again.');
    }
}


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
