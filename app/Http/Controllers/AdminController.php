<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Team;
use App\Models\Link;
use App\Models\About;
use App\Models\Welcome;




class AdminController extends Controller
{
    public function welcome(){
        $welcomeContents=Welcome::all();
        return view('admin.welcome',compact('welcomeContents'));
    }

    public function about(){
        $aboutContents=About::all();
        return view('admin.aboutus',compact('aboutContents'));
    }

    public function useradd(){
        return view('admin.adduser');
    }

    public function category(){
        $categories = Category::all();
        return view('admin.category',compact('categories'));
    }


    public function addCategory(Request $request){
  
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:categories,title',
        ]);

        // If validation fails, redirect back with errors
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create the category
        $category = Category::create([
            'title' => $request->title,
        ]);

        // Redirect with success message
        return redirect()->to('/admin-home/category')
            ->with('success', 'Category added successfully!');
    }

    Public function destroy($id){
        $category = Category::find($id);
        $category->delete();
        return redirect()->to('/admin-home/category')
        ->with('success','Category deleted successfully');

    }


    public function TeamPage(){
        $teamMembers=Team::all();
        return view('admin.team',compact('teamMembers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teams,email',
            'address' => 'required|string',
            'contact' => 'required|string',
            'facebook_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('team', 'public');
        }

        Team::create($validated);

        return redirect()->to('/admin-home/our-team')->with('success', 'Team member added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $team=Team::find($id);
        return view('admin.team-edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $team=Team::find($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teams,email,'.$team->id,
            'address' => 'required|string',
            'contact' => 'required|string',
            'facebook_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($team->image) {
                Storage::disk('public')->delete($team->image);
            }
            $validated['image'] = $request->file('image')->store('team', 'public');
        }

        $team->update($validated);

        return redirect()->to('/admin-home/our-team')->with('success', 'Team member updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $team=Team::find($id);
        if ($team->image) {
            Storage::disk('public')->delete($team->image);
        }
        
        $team->delete();

        return redirect()->to('/admin-home/our-team')->with('success', 'Team member deleted successfully!');
    }


    public function linkView(){
        $links=Link::all();
        return view('admin.link',compact('links'));
    }

    public function aboutStore(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'description' =>'required|string|max:65535',
        'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Assuming your file input is named 'file'
    ]);

    // Handle file upload
    if ($request->hasFile('file')) {
        // Store the image in the 'public/about_images' directory
        $imagePath = $request->file('file')->store('about_images', 'public');
        
        // Create new About entry
        $about = About::create([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'image' => $imagePath, // Storing the path to the image
        ]);

        // Redirect back with success message
        return redirect()->back()->with('success', 'About content created successfully!');
    }

    // If no file was uploaded (though validation requires it)
    return redirect()->back()->with('error', 'Image upload failed!');
}
    public function aboutUpdate(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:65535',
        'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $about = About::findOrFail($id);

    if ($request->hasFile('file')) {
        // Delete old image if exists
        if ($about->image) {
            Storage::disk('public')->delete($about->image);
        }
        
        // Store new image
        $imagePath = $request->file('file')->store('about_images', 'public');
        $about->image = $imagePath;
    }

    $about->title = $request->title;
    $about->description = $request->description;
    $about->save();

    return redirect()->back()->with('success', 'About content updated successfully!');
}

public function aboutDestroy($id)
{
    try {
        // Find the about entry
        $about = About::findOrFail($id);

        // Delete the associated image if it exists
        if ($about->image) {
            $imagePath = 'public/' . $about->image;
            if (Storage::exists($imagePath)) {
                Storage::delete($imagePath);
            }
        }

        // Delete the database record
        $about->delete();

        return redirect()->back()->with('success', 'About content deleted successfully!');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error deleting about content: ' . $e->getMessage());
    }
}


// this is the controller function for the welcome page 
   public function welcomeStore(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'description' =>'required|string|max:65535',
        'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Assuming your file input is named 'file'
    ]);

    // Handle file upload
    if ($request->hasFile('file')) {
        // Store the image in the 'public/about_images' directory
        $imagePath = $request->file('file')->store('welcome_images', 'public');
        
        // Create new About entry
        $welcome = Welcome::create([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'image' => $imagePath, // Storing the path to the image
        ]);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Welcome content created successfully!');
    }

    // If no file was uploaded (though validation requires it)
    return redirect()->back()->with('error', 'Image upload failed!');
}
    public function welcomeUpdate(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:65535',
        'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $welcome = Welcome::findOrFail($id);

    if ($request->hasFile('file')) {
        // Delete old image if exists
        if ($welcome->image) {
            Storage::disk('public')->delete($welcome->image);
        }
        
        // Store new image
        $imagePath = $request->file('file')->store('welcome_images', 'public');
        $welcome->image = $imagePath;
    }

    $welcome->title = $request->title;
    $welcome->description = $request->description;
    $welcome->save();

    return redirect()->back()->with('success', 'Welcome content updated successfully!');
}

public function welcomeDestroy($id)
{
    try {
        // Find the about entry
        $welcome = Welcome::findOrFail($id);

        // Delete the associated image if it exists
        if ($welcome->image) {
            $imagePath = 'public/' . $welcome->image;
            if (Storage::exists($imagePath)) {
                Storage::delete($imagePath);
            }
        }

        // Delete the database record
        $welcome->delete();

        return redirect()->back()->with('success', 'Welcome content deleted successfully!');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error deleting welcome content: ' . $e->getMessage());
    }
}

public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'message' => 'required',
        ]);
        
        // Send email
        Mail::to('your-email@example.com')->send(new ContactFormMail($validated));
        
        return redirect()->back()->with('success', 'Thank you for your message!');
    }

}

