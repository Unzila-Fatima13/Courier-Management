@extends('agent.layouts.master')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-black tracking-tight text-white">Edit Shipment</h1>
        <p class="text-slate-400 mt-2">Tracking Number: <span class="text-emerald-500 font-bold">{{ $shipment->tracking_number }}</span></p>
    </div>
    <a href="{{ route('agent.shipments') }}" class="bg-slate-800 hover:bg-slate-700 text-white px-6 py-3 rounded-xl font-bold text-sm transition-colors border border-white/5">
        <i class="fas fa-arrow-left mr-2"></i> Back to List
    </a>
</div>

<div class="bg-[#161b2a] border border-white/5 rounded-2xl p-8">
    <form action="{{ route('agent.shipment.update', $shipment->id) }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- Sender Details -->
            <div>
                <h3 class="text-lg font-bold text-emerald-500 border-b border-white/5 pb-3 mb-5 flex items-center gap-2">
                    <i class="fas fa-user"></i> Sender Details
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Name</label>
                        <input type="text" name="sender_name" value="{{ $shipment->sender_name }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:outline-none transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Phone</label>
                        <input type="text" name="sender_phone" value="{{ $shipment->sender_phone }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:outline-none transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">From City</label>
                        <input type="text" name="from_city" value="{{ $shipment->from_city }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:outline-none transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Address</label>
                        <textarea name="sender_address" rows="3" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:outline-none transition-colors resize-none" required>{{ $shipment->sender_address }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Receiver Details -->
            <div>
                <h3 class="text-lg font-bold text-blue-500 border-b border-white/5 pb-3 mb-5 flex items-center gap-2">
                    <i class="fas fa-user-check"></i> Receiver Details
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Name</label>
                        <input type="text" name="receiver_name" value="{{ $shipment->receiver_name }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:outline-none transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Phone</label>
                        <input type="text" name="receiver_phone" value="{{ $shipment->receiver_phone }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:outline-none transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">To City</label>
                        <input type="text" name="to_city" value="{{ $shipment->to_city }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:outline-none transition-colors" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Address</label>
                        <textarea name="receiver_address" rows="3" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-blue-500 focus:outline-none transition-colors resize-none" required>{{ $shipment->receiver_address }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipment Specifics & Status -->
        <div class="mt-10">
            <h3 class="text-lg font-bold text-indigo-500 border-b border-white/5 pb-3 mb-5 flex items-center gap-2">
                <i class="fas fa-boxes"></i> Shipment Details & Status
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Type</label>
                    <select name="type" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:outline-none transition-colors appearance-none" required>
                        <option value="Document" {{ $shipment->type == 'Document' ? 'selected' : '' }}>Document</option>
                        <option value="Parcel" {{ $shipment->type == 'Parcel' ? 'selected' : '' }}>Parcel</option>
                        <option value="Heavy" {{ $shipment->type == 'Heavy' ? 'selected' : '' }}>Heavy Goods</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Weight (kg)</label>
                    <input type="number" step="0.01" name="weight" value="{{ $shipment->weight }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:outline-none transition-colors" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Charges ($)</label>
                    <input type="number" step="0.01" name="charges" value="{{ $shipment->charges }}" class="w-full bg-[#0b0f1a] border border-white/5 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:outline-none transition-colors" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-amber-500 uppercase tracking-widest mb-2">Status</label>
                    <select name="status" class="w-full bg-amber-500/10 border border-amber-500/30 rounded-xl px-4 py-3 text-amber-500 font-bold focus:border-amber-500 focus:outline-none transition-colors appearance-none" required>
                        <option value="Pending" {{ $shipment->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="In Transit" {{ $shipment->status == 'In Transit' ? 'selected' : '' }}>In Transit</option>
                        <option value="Delivered" {{ $shipment->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-white/5 pt-8 flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-10 py-4 rounded-xl font-bold transition-all shadow-lg shadow-blue-600/20 active:scale-95 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> Update Shipment
            </button>
        </div>
    </form>
</div>
@endsection
