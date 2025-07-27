<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactFormMail;
use App\Models\Site;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(ContactFormRequest $request)
{
    $site = Site::first();
   
    
    if (!$site || !$site->email) {
        return back()->with('error', 'No recipient email configured');
    }

    try {
        Mail::to($site->email)->send(new ContactFormMail(
            $request->name,
            $request->email,
            $request->message
        ));
        
        return back()->with('success', 'Message sent successfully!');
        
    } catch (\Exception $e) {
        \Log::error('Email failed: '.$e->getMessage());
        return back()->with('error', 'Failed to send message: '.$e->getMessage());
    }
}
}