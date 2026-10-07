<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::where('email', '!=', 'imanzilabs@gmail.com')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,author,user,platform_admin'
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(\App\Models\User $user)
    {
        if ($user->email === 'imanzilabs@gmail.com' && auth()->user()->email !== 'imanzilabs@gmail.com') {
            return redirect()->route('admin.users.index')->withErrors('Unauthorized.');
        }
        return view('admin.users.edit', compact('user'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\User $user)
    {
        if ($user->email === 'imanzilabs@gmail.com' && auth()->user()->email !== 'imanzilabs@gmail.com') {
            return redirect()->route('admin.users.index')->withErrors('Unauthorized.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,author,user,platform_admin'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(\App\Models\User $user)
    {
        if ($user->email === 'imanzilabs@gmail.com') {
            return back()->withErrors('Unauthorized.');
        }
        if ($user->id === auth()->id()) {
            return back()->withErrors('You cannot delete yourself.');
        }
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function bulkDestroy(\Illuminate\Http\Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'No users selected.');
        }

        $superAdmin = \App\Models\User::where('email', 'imanzilabs@gmail.com')->first();
        if ($superAdmin && in_array($superAdmin->id, $ids)) {
            return back()->with('error', 'Unauthorized action.');
        }

        if (in_array(auth()->id(), $ids)) {
            return back()->with('error', 'You cannot delete your own account via bulk action.');
        }

        \App\Models\User::whereIn('id', $ids)->delete();
        
        return back()->with('success', 'Selected users deleted successfully.');
    }
}
