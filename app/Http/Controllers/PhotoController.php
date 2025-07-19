<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Photo;
use App\Models\Category;
use App\Models\Album;

use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function add()
    {
        
        return view('admin.addphoto');
    }


// this is the controller function to view the add album page
    public function storepage(){
        return view('admin.addalbum');
    }

    // this is the controller function to store the album to the album page 
    public function store(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048' // 2MB max
        ]);

        try {
            // Handle image upload
            if ($request->hasFile('image')) {
                // Store the image in the 'public/albums' directory
                $imagePath = $request->file('image')->store('albums', 'public');
                $validatedData['image'] = $imagePath;
            }

            // Create the album
            $album = Album::create($validatedData);

            // Redirect with success message
            return redirect()->to('admin-home/photo-gallery')
                             ->with('success', 'Album created successfully!');

        } catch (\Exception $e) {
            // If there's an error, redirect back with error message
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Error creating album: ' . $e->getMessage());
        }
    }


    public function index()
    {
        
       $albums=Album::all();
        return view('admin.album', compact('albums'));
    }


    public function album_edit($id){
        $album=Album::find($id);
        return view('admin.editalbum',compact('album'));
    }

   public function update(Request $request, Photo $photo)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date' => 'required|date',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Handle image update if new file is uploaded
    if ($request->hasFile('photo')) {
        // Delete old image
        Storage::disk('public')->delete($photo->image);
        
        // Store new image
        $path = $request->file('photo')->store('photos', 'public');
        $validated['image'] = $path;
    }

    $photo->update($validated);

    return redirect()->to('/admin-home/photo-gallery')->with('success', 'Photo updated successfully!');
}
// this is the delete controller function for the delete of the album 
 public function delete($id)
    {
        try {
            // Find the album
            $album = Album::findOrFail($id);
            
            // Delete associated photos first (if needed)
            if ($album->photos()->exists()) {
                foreach ($album->photos as $photo) {
                    // Delete photo file from storage
                    if ($photo->image && Storage::exists('public/' . $photo->image)) {
                        Storage::delete('public/' . $photo->image);
                    }
                    $photo->delete();
                }
            }
            
            // Delete the album cover image
            if ($album->image && Storage::exists('public/' . $album->image)) {
                Storage::delete('public/' . $album->image);
            }
            
            // Delete the album
            $album->delete();
            
            return redirect()->to('/admin-home/photo-gallery')
                            ->with('success', 'Album deleted successfully!');
                            
        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Error deleting album: ' . $e->getMessage());
        }
    }

    // this is the controller function which is used to return the view for the selected album 
    public function showPhotos(Album $album)
{
    return view('admin.album_photos', [
        'album' => $album,
        'photos' => $album->photos()->paginate(12) // Paginate photos
    ]);
}

// this is the controller function for the storing the photos in the certain album 

public function storePhotos(Request $request, Album $album)
{
    // Validate the request
    $validated = $request->validate([
        'photos' => 'required|array|max:10',
        'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'photo_titles' => 'required|array|size:'.count($request->file('photos')),
        'photo_titles.*' => 'required|string|max:255',
        'photo_descriptions' => 'sometimes|array',
        'photo_descriptions.*' => 'nullable|string|max:500',
        'date' => 'required|date',
        // Removed 'category' from validation since we'll use album title
    ]);

    try {
        // Process each uploaded photo
        foreach ($request->file('photos') as $index => $photo) {
            // Generate unique filename
            $filename = Str::slug($validated['photo_titles'][$index]) . '-' . Str::random(6) . '.' . $photo->extension();
            
            // Store the image
            $path = $photo->storeAs(
                'albums/' . $album->id, 
                $filename, 
                'public'
            );

            // Create photo record using album title as category
            Photo::create([
                'album_id' => $album->id,
                'title' => $validated['photo_titles'][$index],
                'description' => $validated['photo_descriptions'][$index] ?? null,
                'category' => $album->title, // Using album title instead of form input
                'image' => $path,
                'date' => $validated['date'],
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Photos uploaded successfully!');

    } catch (\Exception $e) {
        \Log::error('Photo upload error: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Error uploading photos: ' . $e->getMessage());
    }
}

//  this is the controller function to delete the photos from galllery
public function deletePhotos($album, $photo)
{
   
    try {
        // Find the photo with album relationship
        $photo = Photo::where('id', $photo)
                     ->where('album_id', $album)
                     ->firstOrFail();


                      \Log::debug('Storage verification', [
    'relative_path' => $photo->image,
    'absolute_path' => storage_path('app/public/' . $photo->image),
    'file_exists' => file_exists(storage_path('app/public/' . $photo->image)),
    'storage_exists' => Storage::disk('public')->exists($photo->image)
]);
        
        \Log::info('Deleting photo', [
            'photo_id' => $photo->id,
            'album_id' => $photo->album_id,
            'path' => $photo->image
        ]);

        // Delete from storage if exists
        if (Storage::disk('public')->exists($photo->image)) {
            if (!Storage::disk('public')->delete($photo->image)) {
                throw new \Exception("Failed to delete file from storage");
            }
        }

        // Delete database record
        $photo->delete();

        return back()->with('success', 'Photo deleted successfully!');

    } catch (\Exception $e) {
        \Log::error('Photo deletion failed', [
            'error' => $e->getMessage(),
            'photo_id' => $photo,
            'album_id' => $album,
            'trace' => $e->getTraceAsString()
        ]);
        
        return back()->with('error', 'Failed to delete photo: ' . $e->getMessage());
    }
}



// this is the controller function to update the photos 
public function updatePhotos(Request $request, Album $album, Photo $photo)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date' => 'required|date',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
    ]);

    // Update photo data
    $photo->title = $validated['title'];
    $photo->description = $validated['description'];
    $photo->date = $validated['date'];

    // Handle image update if provided
    if ($request->hasFile('image')) {
        // Delete old image if it exists
        if ($photo->image && Storage::exists($photo->image)) {
            Storage::delete($photo->image);
        }
        
        // Store new image
        $photo->image = $request->file('image')->store('albums/' . $album->id, 'public');
    }

    $photo->save();

    return response()->json(['message' => 'Photo updated successfully']);
}

public function editCategory($id){
    $categories=Category::all();
    $category=Category::find($id);
    return view('admin.editCategory',compact('category','categories'));
}

public function updateCategory(Request $request, $id)
{
    // Validate incoming data
    $request->validate([
        'title' => 'required|string|max:255',
       
    ]);

    // Find the category by ID
    $category = Category::findOrFail($id);

    // Update the category
    $category->title = $request->input('title');
    $category->save();

    // Redirect with success message
    return redirect()->route('albums.photos.show')->with('success', 'Category updated successfully!');
}

public function deleteCategory($id)
{
    // Find the category by ID or fail
    $category = Category::findOrFail($id);

    // Optional: Delete all photos related to this category if needed
    // $category->photos()->delete();

    // Delete the category
    $category->delete();

    // Redirect back with success message
    return redirect('/admin-home/photo-gallery')->with('success', 'Category deleted successfully!');
}

public function viewGallery($id)
{
    // Assuming you have Category and Photo models with relationships set
    $category = Category::with('photos')->findOrFail($id);

    // Pass photos and category info to the view
    return view('admin.gallery', [
        'category' => $category,
        'photos' => $category->photos,
    ]);
}

// In your AlbumController.php
public function toggleSlider(Album $album)
{
    try {
        // Toggle the slider status
        $album->update([
            'slider' => !$album->slider
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'newStatus' => $album->fresh()->slider
        ]);
    } catch (\Exception $e) {
        \Log::error("Slider toggle failed: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to update status: ' . $e->getMessage()
        ], 500);
    }
}

}