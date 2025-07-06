<?php

namespace App\Http\Controllers;

use App\Models\Video;

use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(){
        $videos=Video::latest()->get();
        return view('admin.videoGallery',compact('videos'));
    }
    public function add(){
        return view('admin.addVideo');
    }
}
