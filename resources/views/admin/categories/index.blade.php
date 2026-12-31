@extends('layouts.namdu')

@section('header_title', 'Kelola Kategori Menu')

@section('content')
<div class="space-y-6" x-data="categoryCrudApp()">
    
    <!-- Title & Add Button -->
    <div class="flex items-center justify-between">
        <h3 class="font-bold text-base text-gray-900">Daftar Kategori Menu</h3>
        <button @click="openAddModal()" 
                class="px-4 py-2.5 bg-[#7A0C16] hover:bg-[#5E0911] text-white font-bold text-xs rounded-xl shadow-md transition">
            + Tambah Kategori Baru
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-gray-500 font-bold uppercase tracking-wider bg-gray-50">
                        <th class="p-4">ID</th>
                        <th class="p-4">Nama Kategori</th>
                        <th class="p-4">Station Pembuatan</th>
                        <th class="p-4">Jumlah Menu</th>
                        <th class="p-4">Terdaftar Pada</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @foreach($categories as $category)
                        <tr class="hover:bg-gray-50/60 transition duration-150">
                            <td class="p-4 font-bold text-gray-900">{{ $category->id }}</td>
                            <td class="p-4 text-gray-900 font-semibold">{{ $category->nama_kategori }}</td>
                            <td class="p-4">
                                @if($category->station === 'bar')
                                    <span class="px-2.5 py-1 bg-cyan-50 text-cyan-800 border border-cyan-200 rounded-lg font-bold text-[10px]">
                                        Bar (Minuman)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-lg font-bold text-[10px]">
                                        Kitchen (Makanan)
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg font-bold">
                                    {{ $category->menus_count }} Item
                                </span>
                            </td>
                            <td class="p-4 text-gray-500">{{ $category->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4 text-center space-x-2">
                                <button @click="openEditModal({ id: {{ $category->id }}, nama_kategori: '{{ $category->nama_kategori }}', station: '{{ $category->station ?? 'kitchen' }}' })"
                                        class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-[10px] font-bold transition">
                                    Edit
                                </button>
                                
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin? Menghapus kategori ini juga akan menghapus semua menu di dalamnya!')">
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

    <!-- Modal Add/Edit Kategori -->
    <div x-show="showModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" x-cloak>
        <div @click.away="showModal = false" class="w-full max-w-sm bg-white rounded-2xl p-6 border border-gray-100 shadow-2xl space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h4 class="font-bold text-gray-900 text-sm" x-text="editMode ? 'Edit Kategori' : 'Tambah Kategori Baru'"></h4>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <!-- Form -->
            <form :action="editMode ? '{{ url('admin/categories') }}/' + categoryForm.id + '/update' : '{{ route('admin.categories.store') }}'" 
                  method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" x-model="categoryForm.nama_kategori" required
                           class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Station Pembuatan</label>
                    <select name="station" x-model="categoryForm.station" required
                            class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                        <option value="kitchen">Kitchen (Makanan / Dapur)</option>
                        <option value="bar">Bar (Minuman)</option>
                    </select>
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
function categoryCrudApp() {
    return {
        showModal: false,
        editMode: false,
        categoryForm: {
            id: '',
            nama_kategori: '',
            station: 'kitchen'
        },

        openAddModal() {
            this.editMode = false;
            this.categoryForm = { id: '', nama_kategori: '', station: 'kitchen' };
            this.showModal = true;
        },

        openEditModal(category) {
            this.editMode = true;
            this.categoryForm = { ...category };
            this.showModal = true;
        }
    }
}
</script>
@endsection
