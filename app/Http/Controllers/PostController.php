<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Str;
use Carbon\Carbon;


use Illuminate\Http\Request;

class PostController extends Controller
{
    public function viewPost(){
        $posts=Post::all();
        $categories=Category::all();
        return view('admin.viewpost',compact('posts','categories'));
    }


public function storePost(Request $request)
{
    // Debug the incoming request
    \Log::info('Post creation attempt', $request->all());
    
    // Validate the request
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'category_id' => 'nullable|integer',
        'new_category' => 'nullable|string|max:255',
        'file' => 'required|file|max:10240,',
        'date' => 'required|date',
        'is_draft' => 'nullable|boolean',
    ]);

    \Log::info('Validation passed', $validatedData);

    // Start database transaction
    \DB::beginTransaction();

    try {
        // Handle category
        if ($request->filled('new_category')) {
            \Log::info('Creating new category', ['name' => $request->new_category]);
            $category = Category::firstOrCreate(
                ['title' => $request->new_category],
                ['title' => $request->new_category]
            );
            $categoryId = $category->id;
        } else {
            $categoryId = $request->category_id;
            \Log::info('Using existing category', ['id' => $categoryId]);
        }

        // Handle file upload
        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        
        \Log::info('Attempting file upload', [
            'original_name' => $originalName,
            'new_name' => $fileName
        ]);

        $path = $file->storeAs('uploads', $fileName, 'public');
        \Log::info('File stored at: ' . $path);

        // Prepare post data
        $postData = [
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'category_id' => $categoryId,
            'file_path' => $path,
            'file_name' => $fileName,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'date' => Carbon::parse($validatedData['date'])->format('Y-m-d H:i:s'),
            'is_draft' => $request->boolean('is_draft'),
        ];

        \Log::info('Post data prepared', $postData);

        // Create the post
        $post = Post::create($postData);
        \Log::info('Post created successfully', ['id' => $post->id]);

        // Commit transaction
        \DB::commit();

        return redirect()->route('admin.post')
               ->with('success', 'Post created successfully!');

    } catch (\Exception $e) {
        // Rollback transaction on error
        \DB::rollBack();
        
        \Log::error('Post creation failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'data' => $postData ?? null
        ]);

        return back()->withInput()
               ->with('error', 'Error: ' . $e->getMessage());
    }
}

// Edit method
public function edit($id)
{
    $post=Post::find($id);
    $categories = Category::all();
    return view('admin.editpost', compact('post', 'categories'));
}

// Update method
public function update(Request $request,$id)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'category_id' => 'nullable|integer',
        'new_category' => 'nullable|string|max:255',
        'file' => 'nullable|file|max:10240|dimensions:min_width=1000,min_height=667',
        'date' => 'required|date',
        'is_draft' => 'nullable|boolean',
    ]);

    $post=Post::find($id);

    try {
        // Handle category
        if ($request->filled('new_category')) {
            $category = Category::firstOrCreate(['title' => $request->new_category]);
            $categoryId = $category->id;
        } else {
            $categoryId = $request->category_id;
        }

        // Handle file upload if new file provided
        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($post->file_path);
            
            $file = $request->file('file');
            $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads', $fileName, 'public');
            
            $post->file_path = $path;
            $post->file_name = $fileName;
            $post->file_type = $file->getClientMimeType();
            $post->file_size = $file->getSize();
        }

        // Update post
        $post->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $categoryId,
            'date' => Carbon::parse($validated['date']),
            'is_draft' => $request->boolean('is_draft'),
        ]);

        return redirect()->route('admin.post')->with('success', 'Post updated successfully!');

    } catch (\Exception $e) {
        return back()->withInput()->with('error', 'Error updating post: ' . $e->getMessage());
    }
}

// Delete method
public function destroy($id)
{
    $post = Post::find($id);
    try {
        // Delete associated file
        if ($post->file_path) {
            Storage::disk('public')->delete($post->file_path);
        }
        
        $post->delete();
        return response()->json(['success' => true]);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}

}
