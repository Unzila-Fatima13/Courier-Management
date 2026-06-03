@extends('user.master')

@section('main')
<div class="space-y-8 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight italic uppercase">
                My <span class="text-blue-500">Shipments</span>
            </h1>
            <p class="text-slate-400 text-sm mt-1 font-medium">Link your tracking ID and monitor your active shipments in real-time.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 px-6 py-4 rounded-2xl font-bold text-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-500/10 text-red-500 border border-red-500/20 px-6 py-4 rounded-2xl font-bold text-sm">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="bg-[#1e293b]/40 backdrop-blur-xl border border-white/10 p-8 rounded-[2.5rem] shadow-2xl relative overflow-hidden group">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-600/10 rounded-full blur-3xl group-hover:bg-blue-600/20 transition-all duration-700"></div>
        
        <div class="relative z-10">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-blue-600/20 rounded-2xl flex items-center justify-center border border-blue-500/30 shadow-inner">
                    <i class="fas fa-link text-blue-400 text-lg"></i>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-white tracking-tight"> <span class="text-blue-500">Tracking Number</span></h3>
                    <p class="text-slate-500 text-[10px] mt-0.5 font-bold uppercase tracking-[0.2em]">Enter tracking ID to sync with your profile</p>
                </div>
            </div>

            <form action="{{ route('shipment.link') }}" method="POST">
                @csrf
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="relative flex-1 group/input">
                        <i class="fas fa-barcode absolute left-5 top-1/2 -translate-y-1/2 text-slate-600 group-focus-within/input:text-blue-500 transition-colors"></i>
                        <input type="text" 
                               name="tracking_number" 
                               placeholder="Enter Tracking Number (e.g. TRK123456)" 
                               class="w-full bg-[#0b0f1a]/80 border border-white/10 rounded-2xl pl-14 pr-5 py-5 text-white font-bold outline-none focus:border-blue-500/50 focus:ring-8 focus:ring-blue-500/5 transition-all placeholder:text-slate-700 text-sm shadow-inner"
                               required>
                    </div>
                    
                    <button type="submit" class="bg-white hover:bg-blue-600 hover:text-white text-slate-900 px-12 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-2xl active:scale-95 flex items-center justify-center gap-3 border border-white/10">
                        <span>Link Shipment</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-[#1e293b]/30 backdrop-blur-md border border-white/5 rounded-[3rem] overflow-hidden shadow-2xl">
        <div class="p-8 border-b border-white/5 bg-white/[0.01] flex items-center justify-between">
            <h3 class="text-white font-black uppercase tracking-widest text-xs italic">Linked <span class="text-blue-500">Shipments</span></h3>
            <div class="px-4 py-1.5 bg-blue-600/20 text-blue-500 rounded-full border border-blue-500/20 text-[9px] font-black uppercase tracking-tighter">Verified Records</div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-[#0b0f1a]/40">
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Tracking ID</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Receiver Details</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Route</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em]">Status</th>
                        <th class="p-6 text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($shipments as $s)
                    <tr class="group hover:bg-blue-500/[0.03] transition-all duration-300">
                        <td class="p-6">
                            <div class="text-blue-500 font-black text-base tracking-tighter">{{ $s->tracking_number }}</div>
                            <div class="text-[10px] text-slate-600 mt-1 font-bold uppercase">{{ $s->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="p-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl flex items-center justify-center text-[11px] font-black text-white border border-white/10 group-hover:border-blue-500/30 transition-all">
                                    {{ substr($s->receiver_name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-slate-200 font-bold text-sm">{{ $s->receiver_name }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $s->receiver_phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-slate-400">{{ $s->from_city }}</span>
                                <div class="h-px w-4 bg-slate-700"></div>
                                <span class="text-xs font-black text-white uppercase italic tracking-wider">{{ $s->to_city }}</span>
                            </div>
                        </td>
                        <td class="p-6">
                            @php
                                $statusClasses = [
                                    'Pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                    'Delivered' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                    'In Transit' => 'bg-blue-500/10 text-blue-500 border-blue-500/20'
                                ];
                                $class = $statusClasses[$s->status] ?? $statusClasses['Pending'];
                            @endphp
                            <span class="px-4 py-2 rounded-xl {{ $class }} text-[9px] font-black uppercase tracking-[0.15em] border">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td class="p-6">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('shipment.print', $s->id) }}" target="_blank" class="w-10 h-10 bg-slate-800/40 text-slate-400 hover:bg-blue-600 hover:text-white rounded-xl flex items-center justify-center transition-all border border-white/5 shadow-lg" title="Print Details">
                                    <i class="fas fa-print text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($shipments->isEmpty())
        <div class="py-24 text-center">
            <div class="w-24 h-24 bg-slate-900/50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 border border-white/5 relative shadow-inner">
                <i class="fas fa-box-open text-3xl text-slate-700"></i>
                <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-blue-600 rounded-full blur-xl opacity-20"></div>
            </div>
            <h4 class="text-white font-black uppercase tracking-widest text-sm italic">No Linked Shipments</h4>
            <p class="text-slate-500 text-xs mt-2 max-w-[250px] mx-auto font-medium leading-relaxed">Enter your tracking number above to link your first shipment to your profile.</p>
        </div>
        @endif
    </div>
</div>
@endsection
