{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourierPro | Authentication</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        body {
            background-color: #0f172a;
            background-image: radial-gradient(circle at 50% 50%, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body>

<div class="max-w-xl w-full mx-4 py-12" x-data="{ isLogin: true }">
    <div class="text-center mb-10">
        <div class="w-20 h-20 bg-indigo-500/10 rounded-[2rem] flex items-center justify-center text-indigo-500 shadow-xl shadow-indigo-500/5 mx-auto mb-4 border border-indigo-500/20">
            <i class="fas" :class="isLogin ? 'fa-shield-alt' : 'fa-user-plus'" class="text-3xl"></i>
        </div>
        <h1 class="text-3xl font-black text-white tracking-tight uppercase italic">
            <span x-show="isLogin">User <span class="text-blue-500">Login</span></span>
            <span x-show="!isLogin">Create <span class="text-emerald-500">Account</span></span>
        </h1>
        <p class="text-slate-400 text-sm mt-2" x-text="isLogin ? 'Access your administrative dashboard' : 'Join our logistics network today'"></p>
    </div>

    @if($errors->any())
    <div class="mb-6 bg-red-500/10 border border-red-500/20 rounded-2xl p-4 backdrop-blur-md">
        <ul class="space-y-1">
            @foreach($errors->all() as $error)
            <li class="text-red-400/80 text-xs font-medium italic flex items-center gap-2">
                <i class="fas fa-circle text-[4px]"></i> {{ $error }}
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] p-8 md:p-10 backdrop-blur-md shadow-2xl relative overflow-hidden">
        
        <form x-show="isLogin" method="POST" action="/login" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-x-4">
            @csrf
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Email Address</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input type="email" name="email" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all placeholder-slate-700" placeholder="admin@pro.com">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Security Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input type="password" name="password" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all placeholder-slate-700" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-blue-600/20">
                Secure Login
            </button>

            <div class="text-center pt-4 border-t border-white/5 mt-4">
                <p class="text-slate-500 text-xs italic">Don't have an account? 
                    <button type="button" @click="isLogin = false" class="text-blue-500 font-black uppercase tracking-tighter hover:underline ml-1">Register Here</button>
                </p>
            </div>
        </form>

        <form x-show="!isLogin" method="POST" action="/register" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" style="display: none;">
            @csrf
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Full Name</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input type="text" name="name" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all placeholder-slate-700" placeholder="Your Name">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Email Address</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input type="email" name="email" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all placeholder-slate-700" placeholder="email@example.com">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Create Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input type="password" name="password" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all placeholder-slate-700" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-emerald-600/20">
                Register Now
            </button>

            <div class="text-center pt-4 border-t border-white/5 mt-4">
                <p class="text-slate-500 text-xs italic">Already have an account? 
                    <button type="button" @click="isLogin = true" class="text-emerald-500 font-black uppercase tracking-tighter hover:underline ml-1">Login Here</button>
                </p>
            </div>
        </form>
    </div>

    <div class="mt-8 text-center">
        <p class="text-slate-600 text-[9px] font-black uppercase tracking-[0.4em]">
            &copy; 2026 CourierPro Logistics • Secure Auth Portal
        </p>
    </div>
</div>

</body>
</html> --}}