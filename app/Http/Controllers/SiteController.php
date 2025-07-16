<?php

namespace App\Http\Controllers;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;


class SiteController extends Controller
{

    public function index(){
        $sites=Site::all();
        return view('admin.siteSetting',compact('sites'));
    }

    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'sitename' => 'required|string|max:255',
        'site_link' => 'required|url|max:255',
        'site_logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'email' => 'required|email|max:255',
        'phone_number' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'fb_link' => 'nullable|url|max:255',
        'insta_link' => 'nullable|url|max:255',
        'twitter_link' => 'nullable|url|max:255',
        'tiktok_link' => 'nullable|url|max:255',
    ]);

    // Handle file upload
    if ($request->hasFile('site_logo')) {
        $path = $request->file('site_logo')->store('site-logos', 'public');
        $validated['site_logo'] = $path; // Store just the filename/path
    }

    Site::create($validated);

    return redirect()->route('site.manage')
        ->with('success', 'Site created successfully.');
}

public function edit($id){
    $site=Site::find($id);
    return view('admin.siteedit',compact('site'));
}

public function update(Request $request, $id)
{
    // Validate the request data
    $validatedData = $request->validate([
        'sitename' => 'required|string|max:255',
        'site_link' => 'required|url|max:255',
        'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'email' => 'nullable|email|max:255',
        'phone_number' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:500',
        'fb_link' => 'nullable|url|max:255',
        'insta_link' => 'nullable|url|max:255',
        'twitter_link' => 'nullable|url|max:255',
        'tiktok_link' => 'nullable|url|max:255',
    ]);

    // Find the site to update
    $site = Site::findOrFail($id);

    // Handle file upload
    if ($request->hasFile('site_logo')) {
        // Delete old logo if exists
        if ($site->site_logo) {
            Storage::delete($site->site_logo);
        }
        
        // Store new logo
        $path = $request->file('site_logo')->store('public/site_logos');
        $validatedData['site_logo'] = str_replace('public/', '', $path);
    } else {
        // Keep the existing logo if no new file was uploaded
        $validatedData['site_logo'] = $request->current_logo;
    }

    // Update the site
    $site->update($validatedData);

    return redirect()->route('site.manage')
        ->with('success', 'Site updated successfully');
}

public function destroy($id)
{
    // Find the site to delete
    $site = Site::findOrFail($id);

    // Delete the logo file if exists
    if ($site->site_logo) {
        Storage::delete($site->site_logo);
    }

    // Delete the site record
    $site->delete();

    return redirect()->route('site.manage')
        ->with('success', 'Site deleted successfully');
}



}
