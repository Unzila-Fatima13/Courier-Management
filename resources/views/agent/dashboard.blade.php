@extends('agent.layouts.master')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-black tracking-tight text-white">Dashboard Overview</h1>
    <p class="text-slate-400 mt-2">Welcome to the Agent Portal. Here's a summary of shipments.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-[#161b2a] border border-white/5 rounded-2xl p-6 relative overflow-hidden group hover:border-blue-500/50 transition-colors">
        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Total</p>
                <h3 class="text-4xl font-black text-white">{{ $total }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <div class="bg-[#161b2a] border border-white/5 rounded-2xl p-6 relative overflow-hidden group hover:border-amber-500/50 transition-colors">
        <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Pending</p>
                <h3 class="text-4xl font-black text-white">{{ $pending }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-500">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="bg-[#161b2a] border border-white/5 rounded-2xl p-6 relative overflow-hidden group hover:border-indigo-500/50 transition-colors">
        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">In Transit</p>
                <h3 class="text-4xl font-black text-white">{{ $transit }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-500">
                <i class="fas fa-truck-fast"></i>
            </div>
        </div>
    </div>

    <div class="bg-[#161b2a] border border-white/5 rounded-2xl p-6 relative overflow-hidden group hover:border-emerald-500/50 transition-colors">
        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex justify-between items-start relative z-10">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Delivered</p>
                <h3 class="text-4xl font-black text-white">{{ $delivered }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>
</div>
@endsection
