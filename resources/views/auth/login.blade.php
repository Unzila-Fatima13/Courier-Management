@extends('layouts.app')

@section('content')
<h2>User Login</h2>

<form action="{{ route('Auth.login') }}" method="POST">
    @csrf

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
    <p>
    You haven't an account?
    <a href="">register</a>
</p>
</form>
@endsection
