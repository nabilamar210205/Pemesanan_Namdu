@extends('layouts.namdu')

@section('header_title', 'Kelola Menu Makanan & Minuman')

@section('content')
<div class="space-y-6" x-data="menuCrudApp()">
    
    <!-- Title & Add Button -->
    <div class="flex items-center justify-between">
        <h3 class="font-bold text-base text-gray-900">Daftar Menu Kafetaria</h3>
        <button @click="openAddModal()" 
                class="px-4 py-2.5 bg-[#7A0C16] hover:bg-[#5E0911] text-white font-bold text-xs rounded-xl shadow-md transition">
            + Tambah Menu Baru
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-gray-500 font-bold uppercase tracking-wider bg-gray-50">
                        <th class="p-4">Gambar</th>
                        <th class="p-4">Nama Menu</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @foreach($menus as $menu)
                        <tr class="hover:bg-gray-50/60 transition duration-150">
                            <!-- Image -->
                            <td class="p-4">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 flex items-center justify-center">
                                    @if($menu->gambar)
                                        <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                    @endif
                                </div>
                            </td>
                            <!-- Details -->
                            <td class="p-4">
                                <div class="font-bold text-gray-900 text-xs">{{ $menu->nama_menu }}</div>
                                <div class="text-[10px] text-gray-500 mt-0.5 line-clamp-1 max-w-[250px]">{{ $menu->deskripsi }}</div>
                            </td>
                            <td class="p-4 text-gray-700 font-semibold">{{ $menu->category ? $menu->category->nama_kategori : '-' }}</td>
                            <td class="p-4 font-extrabold text-[#7A0C16]">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td class="p-4">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold 
                                        {{ $menu->stok == 0 ? 'bg-rose-100 text-rose-800 border border-rose-200' : ($menu->stok <= 5 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-gray-100 text-gray-800 border border-gray-200') }}">
                                        {{ $menu->stok }} Porsi
                                    </span>
                                    @if($menu->recipeItems->count() > 0)
                                        <span class="text-[9px] text-emerald-700 font-bold bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200">
                                            ✓ Auto BOM
                                        </span>
                                    @else
                                        <span class="text-[9px] text-gray-400 font-medium">
                                            Manual
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider 
                                    @if($menu->status === 'tersedia') bg-emerald-100 text-emerald-800 border border-emerald-200
                                    @elseif($menu->status === 'menipis') bg-amber-100 text-amber-800 border border-amber-200
                                    @else bg-rose-100 text-rose-800 border border-rose-200
                                    @endif">
                                    {{ $menu->status === 'menipis' ? 'SEDIKIT LAGI' : $menu->status }}
                                </span>
                            </td>
                            <td class="p-4 text-center space-x-1.5">
                                <a href="{{ route('admin.recipes.show', $menu->id) }}"
                                   class="px-2.5 py-1.5 bg-[#7A0C16]/10 border border-[#7A0C16]/30 hover:bg-[#7A0C16] text-[#7A0C16] hover:text-white rounded-lg text-[10px] font-bold transition inline-block">
                                    Resep (BOM)
                                </a>

                                <button @click="openEditModal({ id: {{ $menu->id }}, category_id: '{{ $menu->category_id }}', nama_menu: '{{ $menu->nama_menu }}', deskripsi: '{{ $menu->deskripsi }}', harga: {{ $menu->harga }}, stok: {{ $menu->stok }}, status: '{{ $menu->status }}' })"
                                        class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-[10px] font-bold transition">
                                    Edit
                                </button>
                                
                                <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-[10px] font-bold transition">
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

    <!-- Modal Add/Edit Menu -->
    <div x-show="showModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-cloak>
        <div @click.away="showModal = false" class="w-full max-w-md bg-white rounded-2xl p-6 border border-gray-100 shadow-2xl max-h-[90vh] overflow-y-auto space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
                <h4 class="font-bold text-gray-900 text-sm" x-text="editMode ? 'Edit Menu' : 'Tambah Menu Baru'"></h4>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <!-- Form -->
            <form :action="editMode ? '{{ url('admin/menus') }}/' + menuForm.id + '/update' : '{{ route('admin.menus.store') }}'" 
                  method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Kategori Menu</label>
                    <select name="category_id" x-model="menuForm.category_id" required
                            class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                        <option value="" class="bg-white text-gray-900">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" class="bg-white text-gray-900">{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Nama Menu</label>
                    <input type="text" name="nama_menu" x-model="menuForm.nama_menu" required
                           class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Deskripsi Menu</label>
                    <textarea name="deskripsi" x-model="menuForm.deskripsi" rows="2"
                              class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Harga (IDR)</label>
                        <input type="number" name="harga" x-model="menuForm.harga" required min="0"
                               class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Stok Porsi</label>
                        <input type="number" name="stok" x-model="menuForm.stok" required min="0"
                               class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Status Ketersediaan</label>
                    <select name="status" x-model="menuForm.status" required
                            class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                        <option value="tersedia" class="bg-white text-gray-900">Tersedia</option>
                        <option value="menipis" class="bg-white text-gray-900">Sedikit Lagi (Menipis)</option>
                        <option value="habis" class="bg-white text-gray-900">Habis</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Gambar Menu (JPG/PNG/WebP, Max 2MB)</label>
                    <input type="file" name="gambar" 
                           class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#7A0C16]/10 file:text-[#7A0C16] hover:file:bg-[#7A0C16]/20">
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-end space-x-2">
                    <button type="button" @click="showModal = false"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-[#7A0C16] hover:bg-[#5E0911] text-white text-xs font-bold rounded-xl shadow-md transition">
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
function menuCrudApp() {
    return {
        showModal: false,
        editMode: false,
        menuForm: {
            id: '',
            category_id: '',
            nama_menu: '',
            deskripsi: '',
            harga: 0,
            stok: 0,
            status: 'tersedia'
        },

        openAddModal() {
            this.editMode = false;
            this.menuForm = { id: '', category_id: '', nama_menu: '', deskripsi: '', harga: 0, stok: 0, status: 'tersedia' };
            this.showModal = true;
        },

        openEditModal(menu) {
            this.editMode = true;
            this.menuForm = { ...menu };
            this.showModal = true;
        }
    }
}
</script>
@endsection
