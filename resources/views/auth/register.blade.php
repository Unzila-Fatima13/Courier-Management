@extends('layouts.app')

@section('content')
<h2>User Registration</h2>

<form action="{{ route('Auth.register') }}" method="POST">
    @csrf

    <label>Name</label>
    <input type="text" name="name" value="{{ old('name') }}" required>

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Register</button>
    <p>
    You already have an account?
    <a href="">Login</a>
</p>
</form>
@endsection
