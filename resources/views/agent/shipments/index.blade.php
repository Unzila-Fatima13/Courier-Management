@extends('agent.layouts.master')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-black tracking-tight text-white">Manage Shipments</h1>
        <p class="text-slate-400 mt-2">View and update shipment statuses</p>
    </div>
    <a href="{{ route('agent.shipment.create') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-3 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-lg shadow-emerald-600/20">
        <i class="fas fa-plus"></i> New Shipment
    </a>
</div>

<div class="bg-[#161b2a] border border-white/5 rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/5">
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tracking #</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Sender</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Receiver</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Route</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="p-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($shipments as $shipment)
                <tr class="hover:bg-white/[0.02] transition-colors">
                    <td class="p-4 font-bold text-white">{{ $shipment->tracking_number }}</td>
                    <td class="p-4">
                        <p class="text-sm font-semibold text-white">{{ $shipment->sender_name }}</p>
                        <p class="text-xs text-slate-400">{{ $shipment->sender_phone }}</p>
                    </td>
                    <td class="p-4">
                        <p class="text-sm font-semibold text-white">{{ $shipment->receiver_name }}</p>
                        <p class="text-xs text-slate-400">{{ $shipment->receiver_phone }}</p>
                    </td>
                    <td class="p-4">
                        <div class="flex items-center gap-2 text-sm text-slate-300">
                            <span>{{ $shipment->from_city }}</span>
                            <i class="fas fa-arrow-right text-[10px] text-slate-500"></i>
                            <span>{{ $shipment->to_city }}</span>
                        </div>
                    </td>
                    <td class="p-4">
                        @if($shipment->status == 'Pending')
                            <span class="bg-amber-500/10 text-amber-500 border border-amber-500/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">{{ $shipment->status }}</span>
                        @elseif($shipment->status == 'In Transit')
                            <span class="bg-indigo-500/10 text-indigo-500 border border-indigo-500/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">{{ $shipment->status }}</span>
                        @elseif($shipment->status == 'Delivered')
                            <span class="bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">{{ $shipment->status }}</span>
                        @else
                            <span class="bg-slate-500/10 text-slate-400 border border-slate-500/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">{{ $shipment->status }}</span>
                        @endif
                    </td>
                    <td class="p-4 flex items-center justify-end gap-2">
                        <a href="{{ route('agent.shipment.edit', $shipment->id) }}" class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit">
                            <i class="fas fa-pen text-xs"></i>
                        </a>
                        <a href="{{ route('agent.shipment.sms', $shipment->id) }}" class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-colors" title="Send SMS">
                            <i class="fas fa-comment-sms text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-400">No shipments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
