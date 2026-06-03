@extends('admin.master')

@section('main')

<div class="space-y-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight">Analytics <span class="text-blue-500">Center</span></h1>
            <p class="text-slate-400 text-sm mt-1">Monitoring logistics flow and delivery efficiency in real-time.</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="bg-slate-800/50 hover:bg-slate-700 text-slate-300 px-5 py-3 rounded-2xl border border-white/5 transition flex items-center gap-2 font-semibold text-sm">
                <i class="fas fa-calendar-day text-blue-500"></i> Today
            </button>
            <button class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl transition shadow-lg shadow-blue-600/20 flex items-center gap-2 font-bold text-sm">
                <i class="fas fa-cloud-download-alt"></i> Export Data
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="group relative bg-[#1e293b]/40 border border-white/5 p-7 rounded-[2.5rem] overflow-hidden transition-all hover:bg-[#1e293b]/60">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fas fa-box text-6xl text-blue-500"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-500 mb-5 group-hover:scale-110 transition-transform">
                    <i class="fas fa-box text-xl"></i>
                </div>
                <p class="text-[11px] uppercase tracking-[0.2em] font-extrabold text-slate-500">Total Shipments</p>
                <div class="flex items-end gap-3 mt-1">
                    <h3 class="text-4xl font-black text-white">{{ $total ?? '1,284' }}</h3>
                    <span class="text-emerald-500 text-xs font-bold mb-1 flex items-center"><i class="fas fa-caret-up mr-1"></i>12%</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-[#1e293b]/40 border border-white/5 p-7 rounded-[2.5rem] overflow-hidden transition-all hover:bg-[#1e293b]/60">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fas fa-clock text-6xl text-amber-500"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-amber-500/10 rounded-2xl flex items-center justify-center text-amber-500 mb-5 group-hover:scale-110 transition-transform">
                    <i class="fas fa-history text-xl"></i>
                </div>
                <p class="text-[11px] uppercase tracking-[0.2em] font-extrabold text-slate-500">Pending</p>
                <div class="flex items-end gap-3 mt-1">
                    <h3 class="text-4xl font-black text-white">{{ $pending ?? '42' }}</h3>
                    <span class="text-slate-400 text-[10px] font-bold mb-1 uppercase tracking-tighter">Queue</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-[#1e293b]/40 border border-white/5 p-7 rounded-[2.5rem] overflow-hidden transition-all hover:bg-[#1e293b]/60">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fas fa-truck text-6xl text-indigo-500"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-indigo-500/10 rounded-2xl flex items-center justify-center text-indigo-500 mb-5 group-hover:scale-110 transition-transform">
                    <i class="fas fa-shipping-fast text-xl"></i>
                </div>
                <p class="text-[11px] uppercase tracking-[0.2em] font-extrabold text-slate-500">In Transit</p>
                <div class="flex items-end gap-3 mt-1">
                    <h3 class="text-4xl font-black text-white">{{ $transit ?? '156' }}</h3>
                    <span class="flex h-2 w-2 mb-2 bg-indigo-500 rounded-full animate-ping"></span>
                </div>
            </div>
        </div>

        <div class="group relative bg-[#1e293b]/40 border border-white/5 p-7 rounded-[2.5rem] overflow-hidden transition-all hover:bg-[#1e293b]/60">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fas fa-check-circle text-6xl text-emerald-500"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-2xl flex items-center justify-center text-emerald-400 mb-5 group-hover:scale-110 transition-transform">
                    <i class="fas fa-check-double text-xl"></i>
                </div>
                <p class="text-[11px] uppercase tracking-[0.2em] font-extrabold text-slate-500">Completed</p>
                <div class="flex items-end gap-3 mt-1">
                    <h3 class="text-4xl font-black text-white">{{ $delivered ?? '1,086' }}</h3>
                    <span class="text-emerald-500 text-[10px] font-bold mb-1 uppercase tracking-tighter">Success</span>
                </div>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 bg-[#0f172a] border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl">
            <div class="p-8 border-b border-white/5 flex items-center justify-between bg-gradient-to-r from-transparent to-white/5">
                <div>
                    <h6 class="font-bold text-white flex items-center text-lg tracking-tight">
                        <i class="fas fa-chart-area mr-3 text-blue-500"></i> Revenue Analytics
                    </h6>
                    <p class="text-xs text-slate-500 mt-1 uppercase tracking-widest font-bold">Monthly Performance</p>
                </div>
                <div class="flex gap-2">
                    <button class="w-8 h-8 rounded-lg hover:bg-white/5 text-slate-500 transition"><i class="fas fa-redo-alt text-xs"></i></button>
                    <button class="w-8 h-8 rounded-lg hover:bg-white/5 text-slate-500 transition"><i class="fas fa-expand-arrows-alt text-xs"></i></button>
                </div>
            </div>
            <div class="p-8">
                <div class="h-80 w-full">
                    <canvas id="myAreaChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-[#0f172a] border border-white/5 rounded-[2.5rem] overflow-hidden shadow-2xl flex flex-col">
            <div class="p-8 border-b border-white/5">
                <h6 class="font-bold text-white flex items-center text-lg tracking-tight">
                    <i class="fas fa-chart-pie mr-3 text-indigo-500"></i> Traffic Sources
                </h6>
            </div>
            <div class="p-8 flex-1 flex flex-col items-center justify-center">
                <div class="h-64 w-full relative">
                    <canvas id="myPieChart"></canvas>
                </div>
                
                <div class="mt-10 w-full space-y-4">
                    <div class="flex items-center justify-between p-3 bg-white/5 rounded-2xl border border-white/5">
                        <div class="flex items-center gap-3">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span class="text-sm text-slate-400 font-medium">Corporate</span>
                        </div>
                        <span class="text-sm font-bold text-white">55%</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-white/5 rounded-2xl border border-white/5">
                        <div class="flex items-center gap-3">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-sm text-slate-400 font-medium">Individual</span>
                        </div>
                        <span class="text-sm font-bold text-white">30%</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>

@endsection