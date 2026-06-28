<div wire:poll.10s class="grid grid-cols-1 md:grid-cols-3 gap-8"> {{-- Update tiap 10 detik --}}
    @foreach($stok as $item)
        @php 
            $persen = ($item->stock_akhir / 5000) * 100;
            $color = Str::contains(strtolower($item->jenis_bbm), 'pertalite') ? 'emerald' : 'amber';
        @endphp

        <div class="bg-slate-900 rounded-[2.5rem] p-8 shadow-2xl relative overflow-hidden border border-white/5">
            {{-- Visual Cairan yang Naik Turun Otomatis --}}
            <div class="absolute bottom-0 left-0 w-full bg-{{$color}}-500/10 transition-all duration-1000" style="height: {{ $persen }}%"></div>

            <div class="relative z-10">
                <div class="flex justify-between items-center mb-6">
                    <span class="px-4 py-1 bg-{{$color}}-500 text-white text-[10px] font-black rounded-lg uppercase tracking-widest">{{ $item->jenis_bbm }}</span>
                    <span class="text-[9px] font-bold text-slate-500 animate-pulse">● LIVE UPDATING</span>
                </div>

                <div class="text-center py-4">
                    <h2 class="text-5xl font-black text-white tabular-nums">
                        {{ number_format($item->stock_akhir, 0, ',', '.') }}
                    </h2>
                    <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest mt-2">Liter Tersedia</p>
                </div>

                <div class="w-full h-2 bg-slate-800 rounded-full mt-4 overflow-hidden">
                    <div class="h-full bg-{{$color}}-500 transition-all duration-1000" style="width: {{ $persen }}%"></div>
                </div>
            </div>
        </div>
    @endforeach
</div>