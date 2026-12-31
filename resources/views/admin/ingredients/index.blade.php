@extends('layouts.namdu')

@section('header_title', 'Manajemen Stok Bahan Baku')

@section('content')
<div class="space-y-6" x-data="{
    addModal: false,
    editModal: false,
    restockModal: false,
    activeIngredient: { id: null, nama_bahan: '', kode_bahan: '', satuan: '', stok_minimal: 0, harga_satuan: 0, deskripsi: '' }
}">

    <!-- Low Stock Alert Banner -->
    @if($lowStockCount > 0 || $outOfStockCount > 0)
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-start space-x-3 text-amber-800">
            <svg class="w-6 h-6 flex-shrink-0 mt-0.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="flex-grow">
                <h4 class="font-bold text-amber-900 text-sm">Peringatan Restock Bahan Baku</h4>
                <p class="text-xs text-amber-700 mt-1">
                    Terdapat <strong>{{ $outOfStockCount }}</strong> bahan baku habis dan <strong>{{ $lowStockCount }}</strong> bahan baku mendekati batas minimal. Segera lakukan restock agar operasional menu tidak terganggu.
                </p>
            </div>
        </div>
    @endif

    <!-- Top Action Bar & Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="glass-panel p-4 rounded-2xl border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium">Total Bahan Baku</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalTypes }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
            </div>
        </div>

        <div class="glass-panel p-4 rounded-2xl border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium">Stok Aman</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ $safeCount }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>

        <div class="glass-panel p-4 rounded-2xl border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium">Stok Menipis</p>
                <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $lowStockCount }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>

        <div class="glass-panel p-4 rounded-2xl border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium">Stok Habis</p>
                <h3 class="text-2xl font-bold text-rose-600 mt-1">{{ $outOfStockCount }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
            </div>
        </div>
    </div>

    <!-- Filters & Action Bar -->
    <div class="glass-panel p-4 rounded-2xl border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('admin.ingredients.index') }}" class="flex flex-wrap items-center gap-3 flex-grow">
            <div class="relative flex-grow max-w-xs">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / kode bahan..."
                    class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7A0C16]">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7A0C16]">
                <option value="">-- Semua Status --</option>
                <option value="aman" {{ $status === 'aman' ? 'selected' : '' }}>Stok Aman</option>
                <option value="menipis" {{ $status === 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="habis" {{ $status === 'habis' ? 'selected' : '' }}>Stok Habis</option>
            </select>

            @if($search || $status)
                <a href="{{ route('admin.ingredients.index') }}" class="text-xs text-gray-500 hover:text-[#7A0C16] underline">Reset Filter</a>
            @endif
        </form>

        <!-- Right Buttons -->
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.ingredients.logs') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium transition flex items-center space-x-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>Riwayat Stok</span>
            </a>

            <button @click="addModal = true" class="px-4 py-2.5 rounded-xl bg-[#7A0C16] hover:bg-[#5E0911] text-white text-sm font-semibold shadow-md transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                <span>Tambah Bahan Baku</span>
            </button>
        </div>
    </div>

    <!-- Ingredients Data Table -->
    <div class="glass-panel rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 font-semibold border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-4">Kode</th>
                        <th class="py-3.5 px-4">Nama Bahan Baku</th>
                        <th class="py-3.5 px-4">Stok Saat Ini</th>
                        <th class="py-3.5 px-4">Stok Minimal</th>
                        <th class="py-3.5 px-4">Est. Harga / Satuan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Dipakai di Menu</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($ingredients as $ing)
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4 font-mono text-xs font-bold text-gray-500">
                                {{ $ing->kode_bahan }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-gray-900 block">{{ $ing->nama_bahan }}</span>
                                @if($ing->deskripsi)
                                    <span class="text-xs text-gray-400 block truncate max-w-xs">{{ $ing->deskripsi }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-gray-900">
                                {{ $ing->formatted_stok }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-500">
                                {{ (float)$ing->stok_minimal == floor($ing->stok_minimal) ? number_format($ing->stok_minimal, 0, ',', '.') : number_format($ing->stok_minimal, 2, ',', '.') }} {{ $ing->satuan }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600 font-medium">
                                Rp {{ number_format($ing->harga_satuan, 0, ',', '.') }} / {{ $ing->satuan }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($ing->status === 'habis')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                        ● Habis
                                    </span>
                                @elseif($ing->status === 'menipis')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                        ▲ Restock
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        ✓ Aman
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-xs font-medium text-gray-600">
                                    {{ $ing->menus_count }} Menu
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1">
                                <!-- Restock Button -->
                                <button @click="
                                    activeIngredient = { id: {{ $ing->id }}, nama_bahan: '{{ addslashes($ing->nama_bahan) }}', satuan: '{{ $ing->satuan }}' };
                                    restockModal = true;
                                " class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold transition" title="Tambah Stok">
                                    + Restock
                                </button>

                                <!-- Edit Button -->
                                <button @click="
                                    activeIngredient = {
                                        id: {{ $ing->id }},
                                        nama_bahan: '{{ addslashes($ing->nama_bahan) }}',
                                        kode_bahan: '{{ $ing->kode_bahan }}',
                                        satuan: '{{ $ing->satuan }}',
                                        stok_minimal: {{ $ing->stok_minimal }},
                                        harga_satuan: {{ $ing->harga_satuan }},
                                        deskripsi: '{{ addslashes($ing->deskripsi ?? '') }}'
                                    };
                                    editModal = true;
                                " class="p-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 transition" title="Edit Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </button>

                                <!-- Delete Button -->
                                <form method="POST" action="{{ route('admin.ingredients.destroy', $ing->id) }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus bahan baku {{ addslashes($ing->nama_bahan) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition" title="Hapus Bahan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">
                                Belum ada data bahan baku. Klik tombol "Tambah Bahan Baku" di atas untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH BAHAN BAKU -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="addModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-lg font-bold text-gray-900">Tambah Bahan Baku Baru</h3>
                <button @click="addModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.ingredients.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Bahan (Opsional)</label>
                        <input type="text" name="kode_bahan" placeholder="Contoh: ING-001" class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Satuan Ukuran *</label>
                        <input type="text" name="satuan" placeholder="gram, ml, pcs, kg" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Bahan Baku *</label>
                    <input type="text" name="nama_bahan" placeholder="Contoh: Bijih Kopi Espresso" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Stok Awal *</label>
                        <input type="number" step="0.01" name="stok" value="0" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Batas Minimal *</label>
                        <input type="number" step="0.01" name="stok_minimal" value="10" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Harga / Satuan (Rp)</label>
                        <input type="number" step="0.01" name="harga_satuan" value="0" class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi / Catatan</label>
                    <textarea name="deskripsi" rows="2" placeholder="Catatan supplier, merek, dll." class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none"></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-3 border-t">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl text-gray-600 bg-gray-100 hover:bg-gray-200 text-sm font-medium">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A0C16] hover:bg-[#5E0911] text-white text-sm font-semibold">Simpan Bahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: EDIT BAHAN BAKU -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-lg font-bold text-gray-900">Edit Bahan Baku</h3>
                <button @click="editModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <form method="POST" :action="'{{ url('admin/ingredients') }}/' + activeIngredient.id + '/update'" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Bahan</label>
                        <input type="text" x-model="activeIngredient.kode_bahan" disabled class="w-full px-3 py-2 bg-gray-100 border rounded-xl text-sm text-gray-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Satuan Ukuran *</label>
                        <input type="text" name="satuan" x-model="activeIngredient.satuan" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Bahan Baku *</label>
                    <input type="text" name="nama_bahan" x-model="activeIngredient.nama_bahan" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Stok Minimal *</label>
                        <input type="number" step="0.01" name="stok_minimal" x-model="activeIngredient.stok_minimal" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Harga / Satuan (Rp)</label>
                        <input type="number" step="0.01" name="harga_satuan" x-model="activeIngredient.harga_satuan" class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi / Catatan</label>
                    <textarea name="deskripsi" rows="2" x-model="activeIngredient.deskripsi" class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none"></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-3 border-t">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl text-gray-600 bg-gray-100 hover:bg-gray-200 text-sm font-medium">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A0C16] hover:bg-[#5E0911] text-white text-sm font-semibold">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: RESTOCK / TAMBAH STOK -->
    <div x-show="restockModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="restockModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-lg font-bold text-gray-900">Restock Bahan Baku</h3>
                <button @click="restockModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <form method="POST" :action="'{{ url('admin/ingredients') }}/' + activeIngredient.id + '/restock'" class="space-y-4">
                @csrf
                <div class="bg-emerald-50 p-3 rounded-xl border border-emerald-100 text-xs text-emerald-800">
                    Menambahkan stok untuk: <strong x-text="activeIngredient.nama_bahan"></strong>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Tambahan Stok (<span x-text="activeIngredient.satuan"></span>) *</label>
                    <input type="number" step="0.01" name="jumlah" required placeholder="Contoh: 1000" class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Supplier</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Pembelian dari Toko Supplier A" class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div class="flex justify-end space-x-3 pt-3 border-t">
                    <button type="button" @click="restockModal = false" class="px-4 py-2 rounded-xl text-gray-600 bg-gray-100 hover:bg-gray-200 text-sm font-medium">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan Restock</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
