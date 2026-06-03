<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Courier Pro | Agent Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #0b0f1a;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #f8fafc;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        .sidebar-premium {
            background: #0f172a;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            width: 280px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .content-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1;
            height: 100vh;
            min-width: 0;
        }

        .main-scrollable {
            flex: 1;
            overflow-y: auto;
            background: #0b0f1a;
            padding: 2.5rem;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.2rem;
            color: #94a3b8;
            border-radius: 12px;
            margin: 0.2rem 1rem;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            background: rgba(16, 185, 129, 0.1); /* Emerald tint for agent */
            color: #10b981;
        }

        .collapse-inner-custom {
            background: rgba(255, 255, 255, 0.02);
            margin: 0.5rem 1.5rem;
            border-radius: 8px;
            padding: 0.4rem 0;
        }

        footer {
            height: 60px;
            background: #0f172a;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>

<body class="flex">

    <aside class="sidebar-premium">
        <div class="p-8 flex items-center space-x-3">
            <div class="bg-emerald-600 p-2.5 rounded-xl shadow-lg shadow-emerald-600/30">
                <i class="fas fa-headset text-white text-xl"></i>
            </div>
            <span class="text-2xl font-black tracking-tighter text-white uppercase">Courier<span class="text-emerald-500 font-light">Agent</span></span>
        </div>

        <nav class="flex-1 overflow-y-auto pt-4">
            <p class="px-8 text-[10px] font-bold text-slate-600 uppercase tracking-widest mb-4">Portal</p>
            <a href="{{ route('agent.dashboard') }}" class="nav-link-custom {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home-alt w-6"></i> <span>Overview</span>
            </a>

            <p class="px-8 text-[10px] font-bold text-slate-600 uppercase tracking-widest mt-8 mb-4">Operations</p>
            <a href="{{ route('agent.shipments') }}" class="nav-link-custom {{ request()->routeIs('agent.shipments') ? 'active' : '' }}">
                <i class="fas fa-boxes w-6"></i> <span>All Shipments</span>
            </a>
            <a href="{{ route('agent.shipment.create') }}" class="nav-link-custom {{ request()->routeIs('agent.shipment.create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle w-6"></i> <span>Add Shipment</span>
            </a>
        </nav>

     
    </aside>

    <div class="content-wrapper">
        <header class="h-20 px-10 flex items-center justify-between border-b border-white/5 bg-[#0b0f1a]/50 backdrop-blur-md">
            <h2 class="text-xs font-bold text-slate-500 uppercase tracking-widest">Agent Portal</h2>
            
            <div class="relative">
                <button onclick="toggleMenu('profileDropdown')" class="flex items-center gap-4 hover:bg-white/5 p-2 px-3 rounded-2xl transition-all border border-transparent hover:border-white/10 group">
                    <div class="text-right hidden md:block">
                        <p class="text-sm font-bold text-white leading-none group-hover:text-emerald-400 transition-colors">Agent</p>
                        <p class="text-[10px] text-blue-500 font-bold uppercase mt-1.5 leading-none tracking-tighter">Support & Logistics</p>
                    </div>
                    
                    <div class="relative">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-emerald-600 to-emerald-400 flex items-center justify-center text-white shadow-lg shadow-emerald-500/20 border border-white/10 font-bold text-lg">
                            A
                        </div>
                        <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-blue-500 border-[3px] border-[#0b0f1a] rounded-full"></span>
                    </div>
                    <i class="fas fa-chevron-down text-[10px] text-slate-500 group-hover:text-white transition-colors"></i>
                </button>

                <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-[#161b2a] border border-white/10 rounded-2xl shadow-2xl z-50 overflow-hidden ring-1 ring-black/50">
                    <div class="p-4 border-b border-white/5 bg-gradient-to-b from-white/5 to-transparent">
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Agent</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="main-scrollable">
            <div class="max-w-[1400px] mx-auto">
                @if(session('success'))
                    <div class="bg-emerald-500/10 border border-emerald-500/50 text-emerald-500 p-4 rounded-xl mb-6">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>

        <footer>
            &copy; 2026 <span class="text-emerald-500 font-extrabold mx-1">COURIER AGENT</span> | All Rights Reserved.
        </footer>
    </div>

    <script>
        function toggleMenu(id) {
            const menu = document.getElementById(id);
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>
