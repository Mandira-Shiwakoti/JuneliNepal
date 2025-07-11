<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Photo;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function add()
    {
        return view('admin.addphoto');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Generate a unique filename
            $filename = Str::slug($validated['title']) . '-' . time() . '.' . $request->file('photo')->getClientOriginalExtension();
            
            // Store the file in 'storage/app/public/photos'
            $path = $request->file('photo')->storeAs('photos', $filename, 'public');

            // Save the correct path to the database
            Photo::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'date' => $validated['date'],
                'image' => $path, // Save the path (e.g., 'photos/filename.jpg')
            ]);
        }

        return redirect()->to('/admin-home/photo-gallery')
            ->with('success', 'Photo added successfully!');
    }

    public function index()
    {
        
        $categories=Category::with('latestPhoto')->get();
        return view('admin.album', compact('categories'));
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
}