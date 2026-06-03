<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Result | Courier Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { background-color: #0b0f1a; color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-glow {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.15) 0%, transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.1) 0%, transparent 40%);
            z-index: -1;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen py-10">
    <div class="bg-glow"></div>
    <div class="w-full max-w-2xl p-8 bg-[#1e293b]/40 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl mx-4">
        
        <div class="flex justify-between items-center mb-8 pb-6 border-b border-white/10">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-widest font-bold mb-1">Tracking Number</p>
                <h1 class="text-3xl font-black text-blue-500 tracking-tight">{{ $shipment->tracking_number }}</h1>
            </div>
            
            @php
                $statusColor = match(strtolower($shipment->status)) {
                    'delivered' => 'text-emerald-400 bg-emerald-400/10 border-emerald-400/20',
                    'in transit' => 'text-blue-400 bg-blue-400/10 border-blue-400/20',
                    default => 'text-amber-400 bg-amber-400/10 border-amber-400/20',
                };
            @endphp
            <div class="px-4 py-2 rounded-xl border {{ $statusColor }} font-black text-xs uppercase tracking-widest">
                {{ $shipment->status }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white/5 rounded-2xl p-6 border border-white/5">
                <div class="flex items-center gap-3 mb-4 text-slate-400">
                    <i class="fas fa-box text-sm"></i>
                    <h3 class="text-xs font-bold uppercase tracking-widest">Courier Info</h3>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Type</span> <span class="font-bold border-b border-dashed border-slate-600/50 pb-0.5">{{ $shipment->type ?: 'Parcel' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Weight</span> <span class="font-bold border-b border-dashed border-slate-600/50 pb-0.5">{{ $shipment->weight ?: 'N/A' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Date</span> <span class="font-bold">{{ $shipment->created_at->format('d M Y') }}</span></div>
                </div>
            </div>

            <div class="bg-white/5 rounded-2xl p-6 border border-white/5">
                <div class="flex items-center gap-3 mb-4 text-slate-400">
                    <i class="fas fa-route text-sm"></i>
                    <h3 class="text-xs font-bold uppercase tracking-widest">Transit Route</h3>
                </div>
                <div class="space-y-4">
                    <div class="relative pl-6 border-l-2 border-slate-700 pb-4">
                        <div class="absolute w-3 h-3 bg-blue-500 rounded-full -left-[7px] top-0 shadow-[0_0_10px_rgba(59,130,246,0.8)]"></div>
                        <p class="text-xs font-bold text-slate-400 uppercase">From</p>
                        <p class="font-bold text-white">{{ $shipment->from_city }}</p>
                    </div>
                    <div class="relative pl-6 border-l-2 border-transparent">
                         <div class="absolute w-3 h-3 bg-slate-700 rounded-full -left-[7px] top-2"></div>
                        <p class="text-xs font-bold text-slate-400 uppercase mt-2">To Destination</p>
                        <p class="font-bold text-white">{{ $shipment->to_city }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-4 pt-4 border-t border-white/10">
            <a href="{{ route('tracking.form') }}" class="flex-1 bg-slate-800 hover:bg-slate-700 text-white text-center font-bold py-3 rounded-xl transition text-xs uppercase tracking-widest mt-2">Track Another</a>
            <a href="{{ url('/') }}" class="flex-1 bg-blue-600 hover:bg-blue-500 shadow-lg shadow-blue-500/20 text-white text-center font-bold py-3 rounded-xl transition text-xs uppercase tracking-widest mt-2">Go Home</a>
        </div>

    </div>
</body>
</html>