@extends('admin.master')

@section('main')

<div class="max-w-4xl mx-auto py-8">
    <div class="flex items-center gap-4 mb-10">
        <div class="w-14 h-14 bg-amber-500/20 rounded-2xl flex items-center justify-center text-amber-500 shadow-lg shadow-amber-500/10">
            <i class="fas fa-user-edit text-2xl"></i>
        </div>
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight uppercase italic">Update <span class="text-amber-500">Agent Profile</span></h1>
            <p class="text-slate-400 text-sm mt-1">Modify account details or reset access credentials for <span class="text-white font-bold">{{ $agent->name }}</span>.</p>
        </div>
    </div>

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] p-10 backdrop-blur-md shadow-2xl relative overflow-hidden">
        <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-amber-500/5 rounded-full blur-3xl"></div>

        <form action="{{ route('admin.update', $agent->id) }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Full Name</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="name" value="{{ $agent->name }}" placeholder="Ahmed Khan" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Email Address</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="email" name="email" value="{{ $agent->email }}" placeholder="agent@courierpro.com" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Contact Number</label>
                    <div class="relative">
                        <i class="fas fa-phone absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="phone" value="{{ $agent->phone }}" placeholder="+92 3-- -------" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Assigned City</label>
                    <div class="relative">
                        <i class="fas fa-city absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="text" name="city" value="{{ $agent->city }}" placeholder="Karachi" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none transition-all" required>
                    </div>
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-1">Update Security Key <span class="text-amber-500/50 normal-case italic font-medium ml-2">(Leave blank to keep current)</span></label>
                    <div class="relative">
                        <i class="fas fa-key absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                        <input type="password" name="password" placeholder="Enter new password only if changing" class="w-full bg-[#0b0f1a] border border-white/10 rounded-2xl pl-12 pr-5 py-4 text-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 outline-none transition-all">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-400 text-slate-900 py-5 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-amber-500/20 flex items-center justify-center gap-3 group">
                    <i class="fas fa-sync-alt group-hover:rotate-180 transition-transform duration-500"></i>
                    <span>Save Profile Changes</span>
                </button>
                <a href="{{ route('admin.agentview') }}" class="px-8 bg-slate-800/50 hover:bg-slate-700 text-slate-300 py-5 rounded-2xl border border-white/5 font-bold text-xs uppercase tracking-widest transition-all text-center">
                    Discard
                </a>
            </div>
        </form>
    </div>
</div>

@endsection