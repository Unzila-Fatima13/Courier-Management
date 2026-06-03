@extends('admin.master')

@section('main')

@php
    $pending = $shipments->filter(fn($s) => strtolower(trim($s->status)) == 'pending')->count();
    $inTransit = $shipments->filter(fn($s) => strtolower(trim($s->status)) == 'in transit')->count();
    $inProgress = $shipments->filter(fn($s) => strtolower(trim($s->status)) == 'in progress')->count();
    $outForDelivery = $shipments->filter(fn($s) => strtolower(trim($s->status)) == 'out of delivery' || strtolower(trim($s->status)) == 'out for delivery')->count();
    $delivered = $shipments->filter(fn($s) => strtolower(trim($s->status)) == 'delivered')->count();
    $total = $shipments->count();
@endphp

<div class="space-y-10 py-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight uppercase italic">Logistics <span class="text-blue-500">Analytics</span></h1>
            <p class="text-slate-400 text-sm mt-1">Real-time overview of your shipment distribution and performance.</p>
        </div>
        <div class="bg-blue-600/10 border border-blue-500/20 px-4 py-2 rounded-xl">
            <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest block">System Status</span>
            <span class="text-white font-bold text-sm flex items-center gap-2">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span> Live Updates
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-[#1e293b]/40 border border-white/5 p-6 rounded-[2rem] backdrop-blur-md hover:border-blue-500/30 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-600/20 rounded-2xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                    <i class="fas fa-boxes text-xl"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Gross Total</span>
            </div>
            <h4 class="text-4xl font-black text-white">{{ $total }}</h4>
            <p class="text-slate-500 text-xs mt-2">Overall shipments handled</p>
        </div>

        <div class="bg-[#1e293b]/40 border border-white/5 p-6 rounded-[2rem] backdrop-blur-md hover:border-amber-500/30 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-500/20 rounded-2xl flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Awaiting</span>
            </div>
            <h4 class="text-4xl font-black text-white">{{ $pending }}</h4>
            <p class="text-slate-500 text-xs mt-2">Pending dispatch</p>
        </div>

        <div class="bg-[#1e293b]/40 border border-white/5 p-6 rounded-[2rem] backdrop-blur-md hover:border-cyan-500/30 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-cyan-500/20 rounded-2xl flex items-center justify-center text-cyan-500 group-hover:scale-110 transition-transform">
                    <i class="fas fa-truck-loading text-xl"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">En Route</span>
            </div>
            <h4 class="text-4xl font-black text-white">{{ $inTransit }}</h4>
            <p class="text-slate-500 text-xs mt-2">Currently on the road</p>
        </div>

        <div class="bg-[#1e293b]/40 border border-white/5 p-6 rounded-[2rem] backdrop-blur-md hover:border-emerald-500/30 transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-500/20 rounded-2xl flex items-center justify-center text-emerald-500 group-hover:scale-110 transition-transform">
                    <i class="fas fa-check-double text-xl"></i>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Completed</span>
            </div>
            <h4 class="text-4xl font-black text-white">{{ $delivered }}</h4>
            <p class="text-slate-500 text-xs mt-2">Successfull deliveries</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-[#1e293b]/40 border border-white/5 p-10 rounded-[2.5rem] backdrop-blur-md">
            <div class="flex items-center justify-between mb-8">
                <h5 class="text-xl font-black text-white uppercase italic">Status <span class="text-blue-500">Distribution</span></h5>
                <i class="fas fa-chart-pie text-slate-600"></i>
            </div>
            
            <div class="relative flex justify-center">
                <div style="width: 320px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-10 rounded-[2.5rem] text-white flex flex-col justify-between shadow-2xl shadow-blue-600/20">
            <div>
                <i class="fas fa-lightbulb text-3xl mb-6 opacity-50"></i>
                <h3 class="text-2xl font-black leading-tight uppercase">Efficiency Score</h3>
                <p class="text-blue-100/70 text-sm mt-4">Based on your delivered vs total shipments ratio.</p>
            </div>
            
            @php
                $efficiency = $total > 0 ? round(($delivered / $total) * 100) : 0;
            @endphp
            
            <div class="mt-10">
                <div class="text-6xl font-black">{{ $efficiency }}%</div>
                <div class="w-full bg-white/20 h-2 rounded-full mt-4 overflow-hidden">
                    <div class="bg-white h-full transition-all duration-1000" style="width: {{ $efficiency }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('statusChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'In Transit', 'In Progress', 'Out for Delivery', 'Delivered'],
        datasets: [{
            data: [{{ $pending }}, {{ $inTransit }}, {{ $inProgress }}, {{ $outForDelivery }}, {{ $delivered }}],
            backgroundColor: [
                'rgba(245, 158, 11, 0.8)', // Amber
                'rgba(6, 182, 212, 0.8)',  // Cyan
                'rgba(100, 116, 139, 0.8)', // Slate
                'rgba(99, 102, 241, 0.8)',  // Indigo
                'rgba(16, 185, 129, 0.8)'  // Emerald
            ],
            borderColor: 'rgba(255, 255, 255, 0.1)',
            borderWidth: 2,
            hoverOffset: 20,
            cutout: '75%'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#94a3b8',
                    font: { size: 11, weight: 'bold', family: 'Inter' },
                    padding: 20,
                    usePointStyle: true
                }
            }
        },
        animation: {
            animateScale: true,
            animateRotate: true
        }
    }
});
</script>

@endsection