@extends('admin.master')

@section('main')

<div class="max-w-2xl mx-auto py-10">
    <div class="flex items-center gap-4 mb-8">
        <div class="w-12 h-12 bg-blue-600/20 rounded-2xl flex items-center justify-center text-blue-500">
            <i class="fas fa-edit text-xl"></i>
        </div>
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight uppercase">Update <span class="text-blue-500">Status</span></h1>
            <p class="text-slate-400 text-sm mt-1">Shipment ID: <span class="text-white font-bold">#{{ $shipment->id }}</span> | Tracking: <span class="text-white font-bold">{{ $shipment->tracking_number }}</span></p>
        </div>
    </div>

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] p-10 backdrop-blur-md shadow-2xl relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-600/5 rounded-full blur-3xl"></div>

        <form action="{{ route('shipment.update', $shipment->id) }}" method="POST" class="space-y-8">
            @csrf
            
            <div class="space-y-4">
                <label class="text-[11px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Current Logistics Status</label>
                
                <div class="relative">
                    <div class="absolute left-5 top-1/2 -translate-y-1/2 text-blue-500">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <select name="status" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-5 text-white font-bold focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all appearance-none cursor-pointer">
                        <option value="Pending" {{ $shipment->status == 'Pending' ? 'selected' : '' }}>
                            🟡 Pending (Awaiting Dispatch)
                        </option>
                        <option value="In Transit" {{ $shipment->status == 'In Transit' ? 'selected' : '' }}>
                            🔵 In Transit (On the Way)
                        </option>
                        <option value="Delivered" {{ $shipment->status == 'Delivered' ? 'selected' : '' }}>
                            🟢 Delivered (Successfully Completed)
                        </option>
                    </select>
                    <div class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-600 pointer-events-none">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 group">
                    <i class="fas fa-save group-hover:scale-125 transition-transform"></i>
                    <span>Confirm Update</span>
                </button>
                
                <a href="{{ route('shipment.index') }}" class="px-8 bg-slate-800/50 hover:bg-slate-700 text-slate-300 py-5 rounded-2xl border border-white/5 font-bold text-xs uppercase tracking-widest transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="mt-8 grid grid-cols-2 gap-4">
        <div class="bg-white/5 rounded-2xl p-4 border border-white/5">
            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Sender</p>
            <p class="text-sm text-white font-medium">{{ $shipment->sender_name }}</p>
        </div>
        <div class="bg-white/5 rounded-2xl p-4 border border-white/5">
            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Destination</p>
            <p class="text-sm text-white font-medium">{{ $shipment->to_city }}</p>
        </div>
    </div>
</div>

@endsection