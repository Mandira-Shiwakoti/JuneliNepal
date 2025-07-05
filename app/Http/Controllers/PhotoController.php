<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Photo;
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

        return redirect()->back()
            ->with('success', 'Photo added successfully!');
    }

    public function index()
    {
        $photos = Photo::latest()->get();
        return view('admin.photoGallery', compact('photos'));
    }
}