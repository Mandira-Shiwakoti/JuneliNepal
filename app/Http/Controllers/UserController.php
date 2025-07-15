<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function index()
    {
        $users = User::where('id','!=', auth()->id())->paginate(10);
        return view('admin.index', compact('users'));
    }

     public function create()
    {
        return view('admin.createuser');
    }
     public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:user,admin,editor',
    ]);

    $validated['password'] = Hash::make($validated['password']);
    $validated['is_admin'] = true; // Set is_admin to true by default
    
    User::create($validated);

    return redirect()->route('users.manage')
        ->with('success', 'User created successfully');
}

     public function edit(User $user)
    {
        return view('admin.edituser', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:master,admin'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'role' => $request->role
        ]);

        return redirect()->route('users.manage')->with('success', 'User updated');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.manage')->with('success', 'User deleted');
    }
}
