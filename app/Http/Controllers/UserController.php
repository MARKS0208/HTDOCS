<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function Users()
    {
        $currentUser = Auth::user();
        $myBranch = $currentUser->branch;
        $users = User::where('branch', $myBranch)
            ->whereIn('user_level', ['Administrator', 'Designer'])
            ->get();

        $countAdministrator = $users->where('user_level', 'Administrator')->count();
        $countDesigner = $users->where('user_level', 'Designer')->count();
        return view("pages.admin-side.users", compact("users", "countAdministrator", "countDesigner"));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'user_level' => ['required', 'string', 'max:255'],
            'branch' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'branch' => $request->branch,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'user_level' => $request->user_level,
        ]);

        event(new Registered($user));

        return redirect()->back()->with('success', 'Added Successfully!');
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$id}",
            'phone_number' => 'required|string|max:20',
            'user_level' => 'required|in:Administrator,Designer,Client',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone_number = $validated['phone_number'];
        $user->user_level = $validated['user_level'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'User updated successfully!');
    }
}
