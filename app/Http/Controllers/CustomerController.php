<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // ======================
    // REGISTER (USER ONLY)
    // ======================
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:customers',
            'password' => 'required',
        ]);

        Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // simple plain text
            'role' => 'user'
        ]);

        return redirect()->back()->with('success', 'Registered Successfully');
    }

    // ======================
    // LOGIN (ADMIN + USER)
    // ======================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)
                            ->where('password', $request->password)
                            ->first();

        if ($customer) {

            // session store
            session([
                'user_id' => $customer->id,
                'name' => $customer->name,
                'role' => $customer->role
            ]);

            // role based redirect
            if ($customer->role == 'admin') {
                return redirect('/dashboard');
            } else {
                return redirect('/customers');
            }
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    // ======================
    // LOGOUT
    // ======================
    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}