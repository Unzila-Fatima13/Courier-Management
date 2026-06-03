<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // ✅ add
use Illuminate\Support\Facades\Auth; // ✅ add

class UserController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // REGISTER
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // ✅ REQUIRED
        ]);

        return redirect()->back()->with('success', 'Account Created Successfully');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('user.dashboard'); 
        }

        return redirect()->back()->with('error', 'Invalid Email or Password');
    }

    public function dashboard()
    {
        $shipments = \App\Models\Shipment::where('user_id', Auth::id())->get();
        return view('user.dashboard', compact('shipments'));
    }
}