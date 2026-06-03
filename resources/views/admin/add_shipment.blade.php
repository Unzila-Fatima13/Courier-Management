@extends('admin.master')

@section('main')

<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight italic">CREATE <span class="text-blue-500">NEW SHIPMENT</span></h1>
            <p class="text-slate-400 text-sm mt-1">Enter courier details to generate a new tracking ID and bill.</p>
        </div>
        <a href="{{ route('shipment.index') }}" class="bg-slate-800/50 hover:bg-slate-700 text-slate-300 px-5 py-2.5 rounded-xl border border-white/5 transition flex items-center gap-2 text-sm">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] p-10 backdrop-blur-md shadow-2xl">
        <form action="{{ route('shipment.store') }}" method="POST" class="space-y-8">
            @csrf

            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center text-blue-500 text-xs">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white uppercase tracking-wider">Sender Details</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Full Name</label>
                        <input type="text" name="sender_name" placeholder="John Doe" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all placeholder:text-slate-700" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Contact Number</label>
                        <input type="text" name="sender_phone" placeholder="+92 --- -------" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all placeholder:text-slate-700" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Pickup Address</label>
                        <input type="text" name="sender_address" placeholder="Street, Area, City" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all placeholder:text-slate-700" required>
                    </div>
                </div>
            </div>

            <hr class="border-white/5">

            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center text-emerald-500 text-xs">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white uppercase tracking-wider">Receiver Details</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Full Name</label>
                        <input type="text" name="receiver_name" placeholder="Jane Smith" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all placeholder:text-slate-700" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Contact Number</label>
                        <input type="text" name="receiver_phone" placeholder="+92 --- -------" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all placeholder:text-slate-700" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Delivery Address</label>
                        <input type="text" name="receiver_address" placeholder="House #, Sector, City" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all placeholder:text-slate-700" required>
                    </div>
                </div>
            </div>

            <hr class="border-white/5">

            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 bg-indigo-500/20 rounded-lg flex items-center justify-center text-indigo-500 text-xs">
                        <i class="fas fa-truck-ramp-box"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white uppercase tracking-wider">Shipment & Logistics</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    <div class="space-y-2 md:col-span-1">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">From City</label>
                        <input type="text" name="from_city" placeholder="Karachi" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-blue-500 outline-none transition-all" required>
                    </div>
                    <div class="space-y-2 md:col-span-1">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">To City</label>
                        <input type="text" name="to_city" placeholder="Lahore" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-blue-500 outline-none transition-all" required>
                    </div>
                    <div class="space-y-2 md:col-span-1">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Parcel Type</label>
                        <select name="type" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-blue-500 outline-none transition-all appearance-none cursor-pointer" required>
                            <option value="Standard">Standard</option>
                            <option value="Fragile">Fragile</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="space-y-2 md:col-span-1">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Weight (KG)</label>
                        <input type="text" name="weight" placeholder="1.5" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl px-5 py-4 text-white focus:border-blue-500 outline-none transition-all" required>
                    </div>
                    <div class="space-y-2 md:col-span-1">
                        <label class="text-[10px] font-extrabold text-slate-500 uppercase tracking-widest ml-1">Total Charges</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-blue-500 font-bold text-sm">Rs.</span>
                            <input type="text" name="charges" placeholder="500" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-blue-500 outline-none transition-all font-bold" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-[0.2em] transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 group">
                    <span>Generate Bill & Save Shipment</span>
                    <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection