<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Pro | Enterprise Logistics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=300;400;600;800&display=swap');
        
        body { 
            background-color: #0b0f1a; 
            color: #f8fafc; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        .bg-glow {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.15) 0%, transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.1) 0%, transparent 40%);
            z-index: -1;
        }

        .auth-card {
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 2.5rem;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Logic for Role Tabs */
        .role-radio, .sub-logic { display: none; }
        .tab-pane { display: none; }

        .tabs-nav {
            background: rgba(15, 23, 42, 0.6);
            border-radius: 1.2rem;
            display: flex;
            padding: 6px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .tab-btn {
            flex: 1; text-align: center; padding: 12px; cursor: pointer;
            font-size: 11px; font-weight: 700; color: #64748b;
            border-radius: 0.9rem; transition: all 0.3s;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        #role-user:checked ~ .tabs-nav label[for="role-user"],
        #role-agent:checked ~ .tabs-nav label[for="role-agent"],
        #role-admin:checked ~ .tabs-nav label[for="role-admin"] {
            background: #ffffff; color: #0f172a;
        }

        #role-user:checked ~ .forms-box #form-user,
        #role-agent:checked ~ .forms-box #form-agent,
        #role-admin:checked ~ .forms-box #form-admin {
            display: block; animation: fadeIn 0.4s ease;
        }

        /* Nested Register Logic within User Tab */
        #reg-toggle:checked ~ .login-fields { display: none; }
        #reg-toggle:checked ~ .register-fields { display: block; animation: fadeIn 0.4s ease; }
        #reg-toggle:not(:checked) ~ .register-fields { display: none; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .input-style {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            width: 100%; padding: 12px 16px; border-radius: 1rem;
            outline: none; font-size: 14px; margin-top: 5px; color: white;
        }

        .input-style:focus { border-color: #3b82f6; }
    </style>
</head>
<body>

    <div class="bg-glow"></div>

    <nav class="fixed top-0 w-full px-8 py-6 z-50">
        <div class="text-2xl font-black tracking-tighter flex items-center gap-2">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-box-open text-xs text-white"></i>
            </div>
            COURIER<span class="text-blue-500 font-light">CORE</span>
        </div>
    </nav>

    <main class="min-h-screen w-full flex flex-col md:flex-row items-center justify-center px-6 py-20 gap-16">
        
        <div class="max-w-xl text-center md:text-left">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                Swift <span class="text-blue-500">Logistics</span> Interface.
            </h1>
            <p class="text-slate-400 text-lg">Smart courier management and real-time tracking dashboard.</p>
        </div>

        <div class="auth-card w-full max-w-[480px]">
            <input type="radio" name="login-role" id="role-user" class="role-radio" {{ session('active_tab') == 'admin' ? '' : 'checked' }}>
            <input type="radio" name="login-role" id="role-agent" class="role-radio">
            <input type="radio" name="login-role" id="role-admin" class="role-radio" {{ session('active_tab') == 'admin' ? 'checked' : '' }}>

            <div class="tabs-nav">
                <label for="role-user" class="tab-btn">User</label>
                <label for="role-agent" class="tab-btn">Agent</label>
                <label for="role-admin" class="tab-btn">Admin</label>
            </div>

            <div class="forms-box">
                @if(session('success'))
                    <p class="mb-4 text-sm font-bold text-emerald-500">{{ session('success') }}</p>
                @endif

                @if(session('error'))
                    <p class="mb-4 text-sm font-bold text-red-500">{{ session('error') }}</p>
                @endif

                <div id="form-user" class="tab-pane">
                    <input type="checkbox" id="reg-toggle" class="sub-logic">

                    <div class="login-fields">
                        <h2 class="text-xl font-bold mb-6">User Login</h2>
                        <form action="{{ route('Auth.login') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Email</label>
                                <input type="email" name="email" placeholder="name@example.com" class="input-style">
                            </div>
                            <div>
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Password</label>
                                <input type="password" name="password" placeholder="••••••••" class="input-style">
                            </div>
                            <button type="submit" class="w-full bg-[#0f172a] hover:bg-slate-800 text-white font-bold py-4 rounded-2xl border border-slate-800 mt-2 active:scale-95 transition-all cursor-pointer">Login</button>
                        </form>
                        <p class="text-center mt-6 text-xs text-slate-500">
                            Don't have an account? 
                            <label for="reg-toggle" class="text-blue-400 font-bold cursor-pointer hover:underline">Register here</label>
                        </p>
                    </div>

                    <div class="register-fields">
                        <h2 class="text-xl font-bold mb-6 text-emerald-500">Create Account</h2>
                        <form action="{{ route('Auth.register') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="text" name="name" placeholder="Name" class="input-style">
                            <input type="email" name="email" placeholder="Email Address" class="input-style">
                            <input type="password" name="password" placeholder="New Password" class="input-style">
                            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-4 rounded-2xl mt-2 active:scale-95 transition-all">Register Now</button>
                        </form>
                        <p class="text-center mt-6 text-xs text-slate-500">
                            Already registered? 
                            <label for="reg-toggle" class="text-blue-400 font-bold cursor-pointer hover:underline">Back to Login</label>
                        </p>
                    </div>
                </div>

                <div id="form-agent" class="tab-pane">
                    <h2 class="text-xl font-bold mb-6">Agent Portal</h2>
                    @if($errors->any())
                        <div class="bg-red-500/10 text-red-500 border border-red-500/20 px-4 py-2 rounded-xl mb-4 text-xs font-bold">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form action="{{ route('agent.login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="email" name="email" placeholder="Agent Email" class="input-style" required>
                        <input type="password" name="password" placeholder="Access Key" class="input-style" required>
                        <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl mt-2 cursor-pointer transition-all hover:bg-black active:scale-95">Start Shift</button>
                    </form>
                </div>

                <div id="form-admin" class="tab-pane">
                    <h2 class="text-xl font-bold mb-6">Admin Access</h2>
                    <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="email" name="admin_email" placeholder="Terminal Email" class="input-style" required>
                        <input type="password" name="admin_password" placeholder="Security Code" class="input-style" required>
                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl mt-2 shadow-lg shadow-blue-900/40 cursor-pointer transition-all hover:bg-blue-500 active:scale-95">Enter Console</button>
                    </form>
                </div>
            </div> 
        </div>
    </main>

    <footer class="fixed bottom-0 w-full p-8 text-center text-[10px] text-slate-600 uppercase tracking-[0.4em]">
        &copy; 2026 CourierCore Logistics
    </footer>

</body>
</html>