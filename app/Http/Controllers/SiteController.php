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

public function update(Request $request, Site $site)
{
    $validated = $request->validate([
        'sitename' => 'required|string|max:255',
        'site_link' => 'required|url|max:255',
        'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'email' => 'required|email|max:255',
        'phone_number' => 'required|string|max:20',
    ]);

    // Handle file upload if new logo provided
    if ($request->hasFile('site_logo')) {
        // Delete old logo if exists
        if ($site->site_logo) {
            Storage::disk('public')->delete($site->site_logo);
        }
        
        $path = $request->file('site_logo')->store('site-logos', 'public');
        $validated['site_logo'] = $path;
    } else {
        // Keep the existing logo if no new one uploaded
        $validated['site_logo'] = $site->site_logo;
    }

    $site->update($validated);

    return redirect()->route('site.manage')
        ->with('success', 'Site updated successfully.');
}

public function destroy(Site $site)
{
    try {
        // Delete logo file if exists
        if ($site->site_logo && Storage::disk('public')->exists($site->site_logo)) {
            Storage::disk('public')->delete($site->site_logo);
        }
        
        $site->delete();
        
        return redirect()->route('site.manage')
            ->with('success', 'Site deleted successfully.');
            
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Error deleting site: '.$e->getMessage());
    }
}



}
