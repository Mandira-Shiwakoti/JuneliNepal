<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class LinkController extends Controller
{
    public function index()
{
    $links = Link::all(); // Assuming you have a Link model
    return view('admin.link', compact('links'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'link' => 'required|url|max:255'
    ]);
    
    Link::create($validated);
    
    return redirect()->back()->with('success', 'Link added successfully!');
}

public function update(Request $request, $id)
{
    
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'link' => 'required|url|max:255'
    ]);
    $link=Link::find($id);
    $link->update($validated);
    
    return redirect()->to('/admin-home/important-link')->with('success', 'Link updated successfully!');
}

public function destroy($id)
{
    $link = Link::find($id);
    $link->delete();
    return redirect()->back()->with('success', 'Link deleted successfully!');
}

public function edit($id){
    $link = Link::find($id);
    return view('admin.editLink',compact('link'));
}
}
