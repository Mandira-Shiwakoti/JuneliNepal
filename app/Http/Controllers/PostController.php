<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function viewPost(){
        return view('admin.viewpost');
    }
}
