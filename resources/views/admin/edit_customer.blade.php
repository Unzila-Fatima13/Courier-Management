@extends('admin.master')

@section('main')

<div class="max-w-4xl mx-auto py-8">
    <div class="flex items-center gap-4 mb-10">
        <div class="w-14 h-14 bg-blue-600/20 rounded-2xl flex items-center justify-center text-blue-500 shadow-lg shadow-blue-600/10">
            <i class="fas fa-shipping-fast text-2xl"></i>
        </div>
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight uppercase italic">Edit <span class="text-blue-500">Shipment</span></h1>
            <p class="text-slate-400 text-sm mt-1">Modify shipment details and update real-time delivery status for ID: <span class="text-white font-bold">#{{ $data->id }}</span></p>
        </div>
    </div>

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] p-10 backdrop-blur-md shadow-2xl relative overflow-hidden">
        
        <form action="{{ url('update/'.$data->id) }}" method="POST" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Sender Name</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="sender_name" value="{{ $data->sender_name }}" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Receiver Name</label>
                    <div class="relative">
                        <i class="fas fa-shipping-fast absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="receiver_name" value="{{ $data->receiver_name }}" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all" required>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Origin City (From)</label>
                    <div class="relative">
                        <i class="fas fa-map-marker-alt absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="from_city" value="{{ $data->from_city }}" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Destination City (To)</label>
                    <div class="relative">
                        <i class="fas fa-flag-checkered absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="to_city" value="{{ $data->to_city }}" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all" required>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Delivery Status</label>
                <div class="relative">
                    <i class="fas fa-tasks absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs pointer-events-none"></i>
                    <select name="status" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all appearance-none cursor-pointer">
                        <option value="Pending" {{ $data->status == 'Pending' ? 'selected' : '' }}>⏳ Pending Approval</option>
                        <option value="In Transit" {{ $data->status == 'In Transit' ? 'selected' : '' }}>🚚 In Transit (En Route)</option>
                        <option value="Delivered" {{ $data->status == 'Delivered' ? 'selected' : '' }}>✅ Successfully Delivered</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-600 text-[10px] pointer-events-none"></i>
                </div>
            </div>

            <div class="pt-6 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 group">
                    <i class="fas fa-save group-hover:scale-125 transition-transform"></i>
                    <span>Update Shipment Details</span>
                </button>
                <a href="{{ url()->previous() }}" class="px-8 bg-slate-800/50 hover:bg-slate-700 text-slate-300 py-5 rounded-2xl border border-white/5 font-bold text-xs uppercase tracking-widest transition-all text-center">
                    Go Back
                </a>
            </div>
        </form>
    </div>
</div>

@endsection