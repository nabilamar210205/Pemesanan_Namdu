@extends('layouts.namdu')

@section('header_title', 'Kelola User / Akun Pengguna')

@section('content')
<div class="space-y-6" x-data="userCrudApp()">
    
<div class="space-y-6" x-data="userCrudApp()">
    
    <!-- Title & Add Button -->
    <div class="flex items-center justify-between">
        <h3 class="font-bold text-base text-gray-900">Daftar Pengguna Sistem</h3>
        <button @click="openAddModal()" 
                class="px-4 py-2.5 bg-[#7A0C16] text-white font-bold text-xs rounded-xl hover:bg-[#5E0911] hover:scale-105 transition shadow-sm">
            + Tambah User Baru
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-200/70 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-700 font-bold uppercase tracking-wider bg-gray-50">
                        <th class="p-4">Nama</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Terdaftar Pada</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="p-4 font-bold text-gray-900">{{ $user->name }}</td>
                            <td class="p-4 text-gray-700 font-medium">{{ $user->email }}</td>
                            <td class="p-4">
                                @php
                                    $roleColors = [
                                        'admin' => 'bg-rose-100 text-rose-800 border border-rose-200',
                                        'kasir' => 'bg-amber-100 text-amber-800 border border-amber-200',
                                        'kitchen' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                        'bar' => 'bg-cyan-100 text-cyan-800 border border-cyan-200',
                                        'host' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $roleColors[$user->role] ?? '' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-600 font-medium">{{ $user->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4 text-center space-x-2">
                                <button @click="openEditModal({ id: {{ $user->id }}, name: '{{ $user->name }}', email: '{{ $user->email }}', role: '{{ $user->role }}' })"
                                        class="px-2.5 py-1.5 bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-700 rounded-lg text-[10px] font-bold transition">
                                    Edit
                                </button>
                                
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-50 border border-rose-200 hover:bg-rose-600 text-rose-700 hover:text-white rounded-lg text-[10px] font-bold transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Add/Edit User -->
    <div x-show="showModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" x-cloak>
        <div @click.away="showModal = false" class="w-full max-w-md bg-white rounded-2xl p-6 border border-gray-200 shadow-2xl">
            <div class="flex justify-between items-center pb-3 border-b border-gray-200 mb-4">
                <h4 class="font-bold text-gray-900 text-sm" x-text="editMode ? 'Edit User' : 'Tambah User Baru'"></h4>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-900 font-bold text-lg">&times;</button>
            </div>

            <!-- Form -->
            <form :action="editMode ? '{{ url('admin/users') }}/' + userForm.id + '/update' : '{{ route('admin.users.store') }}'" 
                  method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PATCH">
                </template>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="userForm.name" required
                           class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Email</label>
                    <input type="email" name="email" x-model="userForm.email" required
                           class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Role Pengguna</label>
                    <select name="role" x-model="userForm.role" required
                            class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 capitalize">
                        <option value="admin">Admin</option>
                        <option value="kasir">Kasir</option>
                        <option value="kitchen">Kitchen (Makanan)</option>
                        <option value="bar">Bar (Minuman)</option>
                        <option value="host">Host Lapangan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                        Password <span x-show="editMode" class="text-[10px] text-amber-600 italic">(kosongkan jika tidak diubah)</span>
                    </label>
                    <input type="password" name="password" :required="!editMode"
                           class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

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
function userCrudApp() {
    return {
        showModal: false,
        editMode: false,
        userForm: {
            id: '',
            name: '',
            email: '',
            role: 'pelanggan'
        },

        openAddModal() {
            this.editMode = false;
            this.userForm = { id: '', name: '', email: '', role: 'pelanggan' };
            this.showModal = true;
        },

        openEditModal(user) {
            this.editMode = true;
            this.userForm = { ...user };
            this.showModal = true;
        }
    }
}
</script>
@endsection
