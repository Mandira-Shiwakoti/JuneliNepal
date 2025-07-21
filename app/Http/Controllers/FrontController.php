<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function about(){
        return view('frontend.aboutPage');
    }

    public function causes(){
        return view('frontend.causes');
    }
    public function news(){
        return view('frontend.newsPage');
    }

    public function contact(){
        return view('frontend.contact');
    }

    public function team(){
        return view('frontend.our-team');
    }


}
