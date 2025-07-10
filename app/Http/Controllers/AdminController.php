<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;
use App\Models\Category;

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
    }

