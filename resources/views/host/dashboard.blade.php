@extends('layouts.namdu')

@section('header_title', 'Dashboard Host Lapangan (Monitoring Meja)')

@section('content')
<div class="space-y-6" x-data="hostDashboardApp()">
    
    <!-- Top summary metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-panel rounded-2xl p-5 border border-rose-200 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-rose-50 text-rose-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Meja Terisi</span>
                <span class="text-2xl font-black text-rose-700 mt-1 block">{{ $occupiedCount }}</span>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5 border border-emerald-200 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-emerald-50 text-emerald-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Meja Kosong (Tersedia)</span>
                <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $emptyCount }}</span>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5 border border-amber-200 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-amber-50 text-amber-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Total Kapasitas Meja</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $tables->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Real-time Table Cards Grid -->
    <div class="glass-panel rounded-2xl p-6 border border-gray-200/70 shadow-sm space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-gray-200">
            <div>
                <h3 class="font-bold text-lg text-gray-900">Monitoring & Kontrol Meja Lapangan</h3>
                <p class="text-xs text-gray-500">Tandai meja kosong jika pelanggan telah selesai / meninggalkan tempat.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($tables as $t)
                <div class="glass-panel rounded-2xl p-4 border transition duration-200 flex flex-col justify-between space-y-3 relative
                            {{ $t->status_meja === 'terisi' ? 'border-rose-300 bg-rose-50/40' : 'border-emerald-200 bg-emerald-50/30' }}">
                    
                    <!-- Header Card -->
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[10px] text-gray-500 font-bold uppercase block tracking-wider">Resto Table</span>
                            <h4 class="font-black text-gray-900 text-base">{{ $t->nomor_meja }}</h4>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shadow-xs
                                    {{ $t->status_meja === 'terisi' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                            {{ $t->status_meja }}
                        </span>
                    </div>

                    <!-- Active Order Status Info if Occupied -->
                    <div class="text-xs space-y-1">
                        @if($t->status_meja === 'terisi')
                            @php $activeOrder = $t->orders->first(); @endphp
                            @if($activeOrder)
                                <div class="p-2 bg-white/80 rounded-xl border border-rose-200 space-y-1 text-[11px]">
                                    <div class="font-bold text-gray-900 truncate">{{ $activeOrder->nama_pemesan ?? 'Pelanggan' }}</div>
                                    <div class="flex justify-between items-center text-[10px]">
                                        <span class="text-gray-500">Status Order:</span>
                                        <span class="font-bold uppercase text-[#7A0C16]">{{ str_replace('_', ' ', $activeOrder->status_order) }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="p-2 bg-white/80 rounded-xl border border-gray-200 text-[10px] text-gray-500 italic">
                                    Ditempati (Manual / Standby)
                                </div>
                            @endif
                        @else
                            <div class="p-2 bg-white/80 rounded-xl border border-emerald-200 text-[10px] text-emerald-700 font-medium text-center">
                                ✓ Siap Digunakan
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-2 border-t border-gray-200/60 flex items-center justify-between space-x-1">
                        @if($t->status_meja === 'terisi')
                            <form action="{{ route('host.tables.update-status', $t->id) }}" method="POST" class="w-full">
                                @csrf
                                <input type="hidden" name="status_meja" value="kosong">
                                <button type="submit" class="w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-xs transition hover:scale-102 active:scale-98">
                                    ✓ Bersihkan (Set Kosong)
                                </button>
                            </form>
                        @else
                            <form action="{{ route('host.tables.update-status', $t->id) }}" method="POST" class="w-full">
                                @csrf
                                <input type="hidden" name="status_meja" value="terisi">
                                <button type="submit" class="w-full py-2 bg-gray-200 hover:bg-rose-100 text-gray-700 hover:text-rose-800 font-bold text-xs rounded-xl border border-gray-300 transition hover:scale-102 active:scale-98">
                                    Tandai Terisi
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function hostDashboardApp() {
    return {
        // Live Real-time Update: WebSocket (instant) + Auto-Polling fallback (3s)
        init() {
            let currentHash = '';
            let reloadQueued = false;

            const safeReload = () => {
                if (reloadQueued) return;
                reloadQueued = true;
                window.location.reload();
            };

            const poll = async () => {
                try {
                    const res = await fetch('{{ route("host.dashboard") }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.hash && currentHash && data.hash !== currentHash) {
                            safeReload();
                        }
                        currentHash = data.hash;
                    }
                } catch(e) {
                    console.warn('Host polling error:', e);
                }
            };

            setInterval(poll, 3000);

            if (window.Echo) {
                try {
                    window.Echo.channel('tables-channel')
                        .listen('.table.status.updated', () => {
                            safeReload();
                        });
                } catch (e) {
                    console.warn('Host Echo subscription error:', e);
                }
            }
        }
    }
}
</script>
@endsection
