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
        $categories = Category::all();
        return view('admin.addphoto',compact('categories'));
    }


   public function store(Request $request)
{
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date' => 'required|date',
        'photos' => 'required|array',
        'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Debug: Log the validated data
    \Log::info('Validated Data:', $validated);

    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            $filename = Str::slug($validated['title']) . '-' . time() . '-' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $path = $photo->storeAs('photos', $filename, 'public');

            // Debug: Log before creating each photo
            \Log::info('Creating photo with:', [
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'path' => $path
            ]);

            $createdPhoto = Photo::create([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'date' => $validated['date'],
                'image' => $path,
            ]);

            // Debug: Log the created photo
            \Log::info('Created Photo:', $createdPhoto->toArray());
        }
    }

    return redirect()->to('/admin-home/photo-gallery')
        ->with('success', 'Photos added successfully!');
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

public function editCategory($id){
    $categories=Category::all();
    return view('admin.editCategory',compact('categories'));
}
}