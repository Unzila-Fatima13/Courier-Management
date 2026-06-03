<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management System</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            margin:0;
            padding:0;
        }
        .navbar{
            background:#0d6efd;
            color:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .navbar a{
            color:white;
            text-decoration:none;
            margin-left:15px;
        }
        .container{
            width:90%;
            max-width:900px;
            margin:30px auto;
            background:white;
            padding:25px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input, button{
            width:100%;
            padding:10px;
            margin-top:8px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }
        button{
            background:#0d6efd;
            color:white;
            border:none;
            cursor:pointer;
        }
        button:hover{
            background:#0b5ed7;
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        table, th, td{
            border:1px solid #ccc;
        }
        th, td{
            padding:10px;
            text-align:left;
        }
        .alert{
            padding:10px;
            border-radius:5px;
            margin-bottom:15px;
        }
        .success{
            background:#d1e7dd;
            color:#0f5132;
        }
        .error{
            background:#f8d7da;
            color:#842029;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong>Courier Management System</strong></div>
    <div>
        <a href="{{ route('tracking.form') }}">Track</a>

        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" style="width:auto; padding:8px 15px;">Logout</button>
            </form>
        @endauth
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>
