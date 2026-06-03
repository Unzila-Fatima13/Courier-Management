<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Courier | Courier Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { 
            background-color: #0b0f1a; color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden;
        }
        .bg-glow {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.15) 0%, transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.1) 0%, transparent 40%);
            z-index: -1;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="bg-glow"></div>
    <div class="w-full max-w-md p-8 bg-[#1e293b]/40 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl mx-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-tight mb-2">Track <span class="text-blue-500">Parcel</span></h1>
            <p class="text-slate-400 text-sm">Enter your tracking number below</p>
        </div>
        
        @if(session('error'))
            <div class="mb-4 bg-red-500/10 border border-red-500/20 text-red-400 text-sm px-4 py-3 rounded-xl flex items-center gap-2 font-bold">
                <i class="fas fa-exclamation-circle pt-0.5"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('tracking.search') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <input type="text" name="tracking_number" placeholder="e.g. TRK123456" required class="w-full bg-[#0f172a]/50 border border-white/5 outline-none rounded-xl px-5 py-4 text-white focus:border-blue-500 transition-colors uppercase tracking-widest text-sm text-center font-bold">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-blue-600/20 flex justify-center items-center gap-2">
                <i class="fas fa-search text-xs"></i> FIND COURIER
            </button>
            <div class="pt-4 text-center">
               <a href="{{ url('/') }}" class="text-xs font-bold text-slate-500 hover:text-white transition uppercase tracking-widest block"><i class="fas fa-arrow-left mr-1"></i> Back to Home</a>
            </div>
        </form>
    </div>
</body>
</html>
