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


    public function edit($id){
        $photo=Photo::find($id);
        return view('admin.editphoto',compact('photo'));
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

public function delete($id){
   try {
        // Find the photo by ID
        $photo = Photo::findOrFail($id);

        // Delete the associated image file from storage
        if ($photo->image && Storage::disk('public')->exists($photo->image)) {
            Storage::disk('public')->delete($photo->image);
        }

        // Delete all photo data from database
        $photo->delete();

        // Redirect with success message
        return redirect()->route('photos.index')
               ->with('success', 'Photo and all its data deleted successfully');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return redirect()->to('/admin-home/photo-gallery')
               ->with('error', 'Photo not found');
               
    } catch (\Exception $e) {
        return redirect()->route('photos.index')
               ->with('error', 'Error deleting photo: ' . $e->getMessage());
    }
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
    return redirect('/admin-home/photo-gallery')->with('success', 'Category updated successfully!');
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

}