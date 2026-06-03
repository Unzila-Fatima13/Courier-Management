@extends('admin.master')

@section('main')

<div class="max-w-4xl mx-auto py-8">
    <div class="flex items-center gap-4 mb-10">
        <div class="w-14 h-14 bg-indigo-600/20 rounded-2xl flex items-center justify-center text-indigo-500 shadow-lg shadow-indigo-600/10">
            <i class="fas fa-user-shield text-2xl"></i>
        </div>
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight uppercase italic">Register <span class="text-indigo-500">New Agent</span></h1>
            <p class="text-slate-400 text-sm mt-1">Assign a new delivery agent to a specific city and grant system access.</p>
        </div>
    </div>

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] p-10 backdrop-blur-md shadow-2xl relative overflow-hidden">
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-indigo-600/10 rounded-full blur-3xl"></div>

        <form action="{{ route('admin.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Agent Full Name</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="name" placeholder="e.g. Ahmed Khan" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Official Email Address</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="email" name="email" placeholder="agent@courierpro.com" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Access Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="password" name="password" placeholder="••••••••" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Contact Number</label>
                    <div class="relative">
                        <i class="fas fa-phone absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="phone" placeholder="+92 3-- -------" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Assigned City / Region</label>
                    <div class="relative">
                        <i class="fas fa-city absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="city" placeholder="e.g. Karachi, Lahore, Islamabad" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all" required>
                    </div>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-indigo-600/20 flex items-center justify-center gap-3 group">
                    <i class="fas fa-user-plus group-hover:scale-125 transition-transform"></i>
                    <span>Create Agent</span>
                </button>
            </div>
        </form>
    </div>

    <div class="mt-8 flex items-center gap-3 px-6 text-slate-500">
        <i class="fas fa-info-circle text-xs"></i>
        <p class="text-[10px] font-bold uppercase tracking-wider">Agents will be able to update shipment status and manage deliveries in their assigned city.</p>
    </div>
</div>

@endsection