<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Courier Pro | Admin Panel</title>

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
            overflow: hidden; /* Screen hilni nahi chahiye */
        }

        /* Sidebar Glass Effect */
        .sidebar-premium {
            background: #0f172a;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            width: 280px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Main Wrapper to push footer down */
        .content-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1;
            height: 100vh;
            min-width: 0;
        }

        /* Scrollable Area */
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
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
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
            flex-shrink: 0; /* Footer upar nahi jayega */
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>

<body class="flex">

    <aside class="sidebar-premium">
        <div class="p-8 flex items-center space-x-3">
            <div class="bg-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-600/30">
                <i class="fas fa-shipping-fast text-white text-xl"></i>
            </div>
            <span class="text-2xl font-black tracking-tighter text-white uppercase">Courier<span class="text-blue-500 font-light">Pro</span></span>
        </div>

        <nav class="flex-1 overflow-y-auto pt-4">
            <p class="px-8 text-[10px] font-bold text-slate-600 uppercase tracking-widest mb-4">Dashboard</p>
            <a href="{{ route('admin.dashboard') }}" class="nav-link-custom active">
                <i class="fas fa-home-alt w-6"></i> <span>Overview</span>
            </a>

            <p class="px-8 text-[10px] font-bold text-slate-600 uppercase tracking-widest mt-8 mb-4">Operations</p>
            
            <div>
                <button onclick="toggleMenu('courierMenu')" class="w-[calc(100%-2rem)] nav-link-custom justify-between">
                    <div class="flex items-center"><i class="fas fa-file-invoice w-6"></i> <span>Create Bill</span></div>
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div id="courierMenu" class="hidden collapse-inner-custom">
                    <a href="{{ route('shipment.create') }}" class="block px-8 py-2 text-sm text-slate-400 hover:text-blue-400">Add Shipment</a>
                    <a href="{{ route('shipment.index') }}" class="block px-8 py-2 text-sm text-slate-400 hover:text-blue-400">Total Shipments</a>
                </div>
            </div>

            <div>
                <button onclick="toggleMenu('agentMenu')" class="w-[calc(100%-2rem)] nav-link-custom justify-between">
                    <div class="flex items-center"><i class="fas fa-user-tie w-6"></i> <span>Create Agents</span></div>
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div id="agentMenu" class="hidden collapse-inner-custom">
                    <a href="{{ route('admin.create') }}" class="block px-8 py-2 text-sm text-slate-400 hover:text-blue-400">Add Agent</a>
                    <a href="{{ route('admin.agentview') }}" class="block px-8 py-2 text-sm text-slate-400 hover:text-blue-400">View Agents</a>
                </div>
            </div>

            <a href="{{ route('status') }}" class="nav-link-custom">
                <i class="fas fa-sync-alt w-6"></i> <span>Status Update</span>
            </a>
            <a href="{{ route('customers.index') }}" class="nav-link-custom">
                <i class="fas fa-users w-6"></i> <span>Customers</span>
            </a>
            <a href="/reports" class="nav-link-custom">
                <i class="fas fa-chart-bar w-6"></i> <span>Reports</span>
            </a>
        </nav>

   <div class="p-6">
    <a href="#" 
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
       class="flex items-center justify-center p-3 bg-red-500/10 text-red-500 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all">
        <i class="fas fa-sign-out-alt mr-2"></i> Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</div>
    </aside>

    <div class="content-wrapper">
        
  <header class="h-20 px-10 flex items-center justify-between border-b border-white/5 bg-[#0b0f1a]/50 backdrop-blur-md">
    <h2 class="text-xs font-bold text-slate-500 uppercase tracking-widest">Admin Control Center</h2>
    
    <div class="relative">
        <button onclick="toggleMenu('profileDropdown')" class="flex items-center gap-4 hover:bg-white/5 p-2 px-3 rounded-2xl transition-all border border-transparent hover:border-white/10 group">
            <div class="text-right hidden md:block">
                <p class="text-sm font-bold text-white leading-none group-hover:text-blue-400 transition-colors">Unzila</p>
                <p class="text-[10px] text-emerald-500 font-bold uppercase mt-1.5 leading-none tracking-tighter">System Administrator</p>
            </div>
            
            <div class="relative">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-blue-600 to-blue-400 flex items-center justify-center text-white shadow-lg shadow-blue-500/20 border border-white/10 font-bold text-lg">
                    U
                </div>
                <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-[3px] border-[#0b0f1a] rounded-full"></span>
            </div>
            <i class="fas fa-chevron-down text-[10px] text-slate-500 group-hover:text-white transition-colors"></i>
        </button>

        <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-56 bg-[#161b2a] border border-white/10 rounded-2xl shadow-2xl z-50 overflow-hidden ring-1 ring-black/50">
            <div class="p-4 border-b border-white/5 bg-gradient-to-b from-white/5 to-transparent">
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Administrator</p>
                <p class="text-xs text-slate-400 mt-1 italic truncate">unzila@gmail.com</p>
            </div>
            
        
        </div>
    </div>
</header>

        <main class="main-scrollable">
            <div class="max-w-[1400px] mx-auto">
                @yield('main')
            </div>
        </main>

        <footer>
            &copy; 2026 <span class="text-blue-500 font-extrabold mx-1">COURIER PRO</span> | All Rights Reserved.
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