<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.main'); // Ya jo bhi aapki file ka naam hai
    }

    public function login(Request $request)
    {

    if ($request->admin_email == 'unzila1@gmail.com' && $request->admin_password == '123123') {
        
       return redirect()->route('admin.dashboard');
        
    } else {
        return back()->with('error', 'Invalid credentials')->with('active_tab', 'admin');
    }

    }
}