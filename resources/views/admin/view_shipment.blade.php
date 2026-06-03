@extends('admin.master')

@section('main')

<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight italic">LOGISTICS <span class="text-blue-500">DATABASE</span></h1>
            <p class="text-slate-400 text-sm mt-1">Manage, monitor, and print all active courier records.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                <input type="text" placeholder="Search tracking..." class="bg-[#1e293b]/40 border border-white/10 rounded-xl pl-10 pr-4 py-2 text-sm text-white focus:border-blue-500 outline-none transition w-64">
            </div>
            <a href="{{ route('shipment.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl transition shadow-lg shadow-blue-600/20 flex items-center gap-2 font-bold text-sm">
                <i class="fas fa-plus"></i> New
            </a>
        </div>
    </div>

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] overflow-hidden backdrop-blur-md shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 text-[11px] uppercase tracking-[0.15em] text-slate-400 font-black">
                        <th class="px-6 py-5">ID</th>
                        <th class="px-6 py-5">Tracking Details</th>
                        <th class="px-6 py-5">Route</th>
                        <th class="px-6 py-5">Parties</th>
                        <th class="px-6 py-5">Status</th>
                        <th class="px-6 py-5 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($shipments as $s)
                    <tr class="hover:bg-white/[0.02] transition-colors group">
                        <td class="px-6 py-4">
                            <span class="text-slate-500 font-bold text-xs">#{{ $s->id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-white font-bold tracking-tight">{{ $s->tracking_number }}</span>
                                <span class="text-[10px] text-blue-500 font-bold uppercase tracking-widest mt-0.5">Express Parcel</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="text-xs">
                                    <p class="text-slate-300 font-bold">{{ $s->from_city }}</p>
                                    <i class="fas fa-arrow-down text-[8px] text-slate-600 my-1 block"></i>
                                    <p class="text-slate-300 font-bold">{{ $s->to_city }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <p class="text-xs text-white"><span class="text-slate-500 font-medium">S:</span> {{ $s->sender_name }}</p>
                                <p class="text-xs text-white"><span class="text-slate-500 font-medium">R:</span> {{ $s->receiver_name }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusClass = match(strtolower($s->status)) {
                                    'delivered' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
                                    'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
                                    'in transit' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                    default => 'bg-slate-500/10 text-slate-500 border-slate-500/20',
                                };
                            @endphp
                            <span class="px-3 py-1.5 rounded-lg border {{ $statusClass }} text-[10px] font-black uppercase tracking-widest">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('shipment.print', $s->id) }}" target="_blank" class="w-9 h-9 rounded-xl bg-slate-800 text-slate-300 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm" title="Print Label">
                                    <i class="fas fa-print text-xs"></i>
                                </a>
                                <a href="{{ route('shipment.edit', $s->id) }}" class="w-9 h-9 rounded-xl bg-slate-800 text-slate-300 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm" title="Edit">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <a href="{{ route('shipment.delete', $s->id) }}" class="w-9 h-9 rounded-xl bg-slate-800 text-red-400/70 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" title="Delete">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($shipments->isEmpty())
        <div class="p-20 text-center">
            <div class="w-20 h-20 bg-slate-800/50 rounded-full flex items-center justify-center mx-auto mb-4 border border-white/5">
                <i class="fas fa-box-open text-3xl text-slate-600"></i>
            </div>
            <h4 class="text-white font-bold">No shipments found</h4>
            <p class="text-slate-500 text-sm">Start by creating your first courier bill.</p>
        </div>
        @endif
    </div>
</div>

@endsection