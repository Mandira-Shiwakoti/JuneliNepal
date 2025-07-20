<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Team;
use App\Models\Link;


class AdminController extends Controller
{
    public function welcome(){
        return view('admin.welcome');
    }

    public function about(){
        return view('admin.aboutus');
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

}

