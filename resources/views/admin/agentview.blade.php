@extends('admin.master')

@section('main')

<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight italic">AGENT <span class="text-indigo-500">DIRECTORY</span></h1>
            <p class="text-slate-400 text-sm mt-1">Manage system access and city assignments for your delivery personnel.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl transition shadow-lg shadow-indigo-600/20 flex items-center gap-2 font-black text-xs uppercase tracking-widest">
                <i class="fas fa-user-plus"></i> Add New Agent
            </a>
        </div>
    </div>

    <div class="bg-[#1e293b]/40 border border-white/5 rounded-[2.5rem] overflow-hidden backdrop-blur-md shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 text-[11px] uppercase tracking-[0.15em] text-slate-400 font-black">
                        <th class="px-6 py-5">ID</th>
                        <th class="px-6 py-5">Agent Profile</th>
                        <th class="px-6 py-5">Contact Details</th>
                        <th class="px-6 py-5">Assigned City</th>
                        <th class="px-6 py-5 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($agents as $agent)
                    <tr class="hover:bg-white/[0.02] transition-colors group">
                        <td class="px-6 py-4">
                            <span class="text-slate-500 font-bold text-xs">#0{{ $agent->id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-indigo-600/20 rounded-full flex items-center justify-center text-indigo-500 font-black text-sm border border-indigo-500/20">
                                    {{ substr($agent->name, 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-white font-bold tracking-tight">{{ $agent->name }}</span>
                                    <span class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">Verified Agent</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 text-xs text-slate-300">
                                    <i class="fas fa-envelope text-[10px] text-indigo-500 w-4"></i>
                                    {{ $agent->email }}
                                </div>
                                <div class="flex items-center gap-2 text-xs text-slate-300">
                                    <i class="fas fa-phone text-[10px] text-indigo-500 w-4"></i>
                                    {{ $agent->phone }}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></span>
                                <span class="text-sm text-white font-medium">{{ $agent->city }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.edit', $agent->id) }}" class="w-9 h-9 rounded-xl bg-slate-800 text-slate-300 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm" title="Edit Profile">
                                    <i class="fas fa-user-edit text-xs"></i>
                                </a>
                                <a href="{{ route('admin.delete', $agent->id) }}" class="w-9 h-9 rounded-xl bg-slate-800 text-red-400/70 flex items-center justify-center hover:bg-red-600 hover:text-white transition shadow-sm" title="Remove Agent">
                                    <i class="fas fa-user-minus text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($agents->isEmpty())
        <div class="p-20 text-center">
            <div class="w-20 h-20 bg-slate-800/50 rounded-[2rem] flex items-center justify-center mx-auto mb-4 border border-white/5">
                <i class="fas fa-users-slash text-3xl text-slate-600"></i>
            </div>
            <h4 class="text-white font-bold">No Agents Registered</h4>
            <p class="text-slate-500 text-sm">Add your first agent to start managing regional deliveries.</p>
        </div>
        @endif
    </div>
</div>

@endsection