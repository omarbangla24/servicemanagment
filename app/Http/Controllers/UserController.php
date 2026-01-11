<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('pages.management.users.index', compact('users'));
    }

    public function create()
    {
        return view('pages.management.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'roles' => 'required|in:admin,staff,customer',
            'password' => 'required|min:6',
        ]);

        User::create([
            'email' => $request->email,
            'roles' => $request->roles,
            'password' => Hash::make($request->password),
        ]);

        Alert::success('Success', 'Successfully Created New User');
        return redirect()->route('indexUser');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('pages.management.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $id,
            'roles' => 'required|in:admin,staff,customer',
            'password' => 'nullable|min:6',
        ]);

        $user->email = $request->email;
        $user->roles = $request->roles;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        Alert::success('Success', 'Successfully Updated User');
        return redirect()->route('indexUser');
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        if ($user->roles === "staff") {
            $user->password = Hash::make("staff123");
        } elseif ($user->roles === "admin") {
            $user->password = Hash::make("admin123");
        } else {
            $user->password = Hash::make("user123");
        }

        $user->save();
        Alert::success('Success', 'Password Reset Successfully');
        return redirect()->route('indexUser');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        Alert::success('Success', 'Successfully Deleted User');
        return redirect()->route('indexUser');
    }
}
