@extends('layouts.namdu')

@section('header_title', 'Kelola Meja & Generate QR Code')

@section('content')
<div class="space-y-6" x-data="tableCrudApp()">
    
    <!-- Title & Add Button -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-bold text-base text-gray-900">Daftar Meja Namdu Coffee</h3>
            <p class="text-[11px] text-gray-500 mt-0.5 flex items-center gap-1.5">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span>Sinkronisasi status meja real-time aktif</span>
            </p>
        </div>
        <button @click="openAddModal()" 
                class="px-4 py-2.5 bg-[#7A0C16] text-white font-bold text-xs rounded-xl hover:bg-[#5E0911] hover:scale-105 transition shadow-sm">
            + Tambah Meja Baru
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-200/70 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-700 font-bold uppercase tracking-wider bg-gray-50">
                        <th class="p-4">QR Code (SVG)</th>
                        <th class="p-4">Nomor Meja</th>
                        <th class="p-4">Status Meja</th>
                        <th class="p-4">Target URL Scan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($tables as $table)
                        <tr class="hover:bg-gray-50 transition duration-150" data-table-row="{{ $table->id }}">
                            <!-- QR Code SVG column -->
                            <td class="p-4">
                                <div class="w-20 h-20 bg-white p-1.5 rounded-lg flex items-center justify-center border border-gray-200 shadow-sm">
                                    {!! QrCode::size(70)->generate($table->scan_url) !!}
                                </div>
                            </td>
                            <!-- Details -->
                            <td class="p-4 font-bold text-gray-900 text-sm">{{ $table->nomor_meja }}</td>
                            <td class="p-4">
                                <span data-table-status-badge="{{ $table->id }}"
                                      class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition-all duration-300
                                    {{ $table->status_meja === 'terisi' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                                    {{ $table->status_meja }}
                                </span>
                            </td>
                            <td class="p-4 text-[10px] text-gray-600 font-medium max-w-[200px] truncate" title="{{ $table->scan_url }}">
                                {{ $table->scan_url }}
                            </td>
                            <td class="p-4 text-center space-x-2">
                                <a href="{{ route('admin.tables.print-qr', $table->id) }}" target="_blank"
                                   class="inline-block px-2.5 py-1.5 bg-amber-50 hover:bg-[#7A0C16] text-amber-800 hover:text-white border border-amber-200 rounded-lg text-[10px] font-bold transition shadow-sm">
                                    Cetak QR
                                </a>

                                <button @click="openEditModal({ id: {{ $table->id }}, nomor_meja: '{{ addslashes($table->nomor_meja) }}', status_meja: statuses[{{ $table->id }}] || '{{ $table->status_meja }}' })"
                                        class="px-2.5 py-1.5 bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-700 rounded-lg text-[10px] font-bold transition">
                                    Edit
                                </button>
                                
                                <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 bg-rose-50 border border-rose-200 hover:bg-rose-600 text-rose-700 hover:text-white rounded-lg text-[10px] font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Add/Edit Meja -->
    <div x-show="showModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" x-cloak>
        <div @click.away="showModal = false" class="w-full max-w-sm bg-white rounded-2xl p-6 border border-gray-200 shadow-2xl">
            <div class="flex justify-between items-center pb-3 border-b border-gray-200 mb-4">
                <h4 class="font-bold text-gray-900 text-sm" x-text="editMode ? 'Edit Meja' : 'Tambah Meja Baru'"></h4>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-900 font-bold text-lg">&times;</button>
            </div>

            <!-- Form -->
            <form :action="editMode ? '{{ url('admin/tables') }}/' + tableForm.id + '/update' : '{{ route('admin.tables.store') }}'" 
                  method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nomor Meja</label>
                    <input type="text" name="nomor_meja" x-model="tableForm.nomor_meja" required placeholder="Contoh: Meja 01"
                           class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <template x-if="editMode">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Status Meja</label>
                        <select name="status_meja" x-model="tableForm.status_meja" required
                                class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                            <option value="kosong">Kosong</option>
                            <option value="terisi">Terisi</option>
                        </select>
                    </div>
                </template>

                <div class="pt-4 border-t border-gray-200 flex justify-end space-x-2">
                    <button type="button" @click="showModal = false"
                            class="px-4 py-2 bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-[#7A0C16] text-white text-xs font-bold rounded-lg hover:bg-[#5E0911] hover:scale-105 transition shadow-sm">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function tableCrudApp() {
    return {
        showModal: false,
        editMode: false,
        statuses: @json($tables->pluck('status_meja', 'id')),
        tableIds: @json($tables->pluck('id')->values()),
        tableForm: {
            id: '',
            nomor_meja: '',
            status_meja: 'kosong'
        },

        init() {
            // Instant real-time via WebSocket (Reverb/Echo)
            if (window.Echo) {
                try {
                    window.Echo.channel('tables-channel')
                        .listen('.table.status.updated', (event) => {
                            if (event && event.id) {
                                this.applyTableStatus(event.id, event.status_meja);
                            }
                        });
                } catch (e) {
                    console.warn('Table Echo subscription error:', e);
                }
            }

            // Lightweight polling fallback (every 3s) without page reload
            setInterval(() => this.pollTableStatuses(), 3000);
        },

        applyTableStatus(id, status) {
            if (!status) return;
            const prev = this.statuses[id];
            this.statuses[id] = status;

            const badge = document.querySelector(`[data-table-status-badge="${id}"]`);
            if (badge) {
                const isOccupied = status === 'terisi';
                badge.textContent = status;
                badge.className = 'inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition-all duration-300 ' +
                    (isOccupied
                        ? 'bg-rose-100 text-rose-800 border border-rose-200'
                        : 'bg-emerald-100 text-emerald-800 border border-emerald-200');

                if (prev && prev !== status) {
                    badge.classList.add('ring-2', 'ring-offset-1', isOccupied ? 'ring-rose-300' : 'ring-emerald-300', 'scale-105');
                    setTimeout(() => {
                        badge.classList.remove('ring-2', 'ring-offset-1', 'ring-rose-300', 'ring-emerald-300', 'scale-105');
                    }, 900);
                }
            }

            if (this.showModal && this.editMode && String(this.tableForm.id) === String(id)) {
                this.tableForm.status_meja = status;
            }
        },

        async pollTableStatuses() {
            try {
                const res = await fetch('{{ route("admin.tables.index") }}', {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (!Array.isArray(data.tables)) return;

                const incomingIds = data.tables.map(t => t.id).sort((a, b) => a - b).join(',');
                const currentIds = [...this.tableIds].sort((a, b) => a - b).join(',');
                if (incomingIds !== currentIds && !this.showModal) {
                    window.location.reload();
                    return;
                }

                data.tables.forEach(t => this.applyTableStatus(t.id, t.status_meja));
            } catch (e) {
                console.warn('Table status polling error:', e);
            }
        },

        openAddModal() {
            this.editMode = false;
            this.tableForm = { id: '', nomor_meja: '', status_meja: 'kosong' };
            this.showModal = true;
        },

        openEditModal(table) {
            this.editMode = true;
            this.tableForm = { ...table };
            this.showModal = true;
        }
    }
}
</script>
@endsection
