@extends('layouts.namdu')

@section('header_title', 'Kelola Resep Menu - ' . $menu->nama_menu)

@section('content')
<div class="space-y-6">

    <!-- Back Button & Menu Header -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.recipes.index') }}" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-medium transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>Kembali ke Daftar Resep</span>
        </a>
    </div>

    <!-- Menu Overview Card with Financial Summary -->
    <div class="glass-panel p-6 rounded-2xl border border-gray-100 flex flex-col xl:flex-row items-center justify-between gap-6 bg-white shadow-xs">
        <div class="flex items-center space-x-4 w-full xl:w-auto">
            <div class="w-24 h-24 rounded-2xl overflow-hidden bg-gray-100 flex-shrink-0 border border-gray-200">
                @if($menu->gambar)
                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                @endif
            </div>

            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-semibold bg-gray-100 text-gray-600 mb-1">
                    {{ $menu->category ? $menu->category->nama_kategori : 'Kategori' }}
                </span>
                <h2 class="text-2xl font-bold text-gray-900">{{ $menu->nama_menu }}</h2>
                <div class="flex items-center space-x-2 mt-1">
                    <span class="text-base font-bold text-[#7A0C16]">
                        Harga Jual: Rp {{ number_format($menu->harga, 0, ',', '.') }} / porsi
                    </span>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold border {{ $menu->profit_margin['badge_color'] }}">
                        {{ $menu->profit_margin['status_label'] }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Recipe & Profit Stats Bar -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 w-full xl:w-auto">
            <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100 text-center">
                <span class="text-[11px] text-gray-500 font-semibold block">Total Komposisi</span>
                <span class="text-lg font-bold text-gray-900 mt-0.5 block">{{ $menu->recipeItems->count() }} Bahan</span>
            </div>

            <div class="bg-emerald-50/70 p-3.5 rounded-xl border border-emerald-100 text-center">
                <span class="text-[11px] text-emerald-800 font-semibold block">HPP Bahan Baku</span>
                <span class="text-lg font-bold text-emerald-800 mt-0.5 block">Rp {{ number_format($menu->profit_margin['hpp'], 0, ',', '.') }}</span>
                <span class="text-[10px] text-emerald-600 font-medium block">Food Cost: {{ $menu->profit_margin['food_cost_percent'] }}%</span>
            </div>

            <div class="bg-amber-50/70 p-3.5 rounded-xl border border-amber-100 text-center">
                <span class="text-[11px] text-amber-800 font-semibold block">Laba Kotor / Porsi</span>
                <span class="text-lg font-bold text-amber-900 mt-0.5 block">Rp {{ number_format($menu->profit_margin['profit'], 0, ',', '.') }}</span>
                <span class="text-[10px] text-amber-700 font-bold block">Margin: {{ $menu->profit_margin['margin_percent'] }}%</span>
            </div>

            <div class="bg-blue-50/70 p-3.5 rounded-xl border border-blue-100 text-center">
                <span class="text-[11px] text-blue-800 font-semibold block">Kapasitas Stok</span>
                <span class="text-lg font-bold text-blue-900 mt-0.5 block">{{ $menu->max_portions }} Porsi</span>
                <span class="text-[10px] text-blue-600 font-medium block">Dari Stok Bahan</span>
            </div>
        </div>
    </div>

    <!-- Pricing Strategy & Profit Simulator (Penentuan Harga Jual di BOM) -->
    <div class="glass-panel p-6 rounded-2xl border border-gray-200/80 bg-white shadow-sm"
         x-data="{
            hpp: {{ (float) $menu->profit_margin['hpp'] }},
            currentPrice: {{ (float) $menu->harga }},
            newPrice: {{ (float) $menu->harga }},
            calcProfit() {
                return Math.max(0, this.newPrice - this.hpp);
            },
            calcMargin() {
                if (this.newPrice <= 0) return 0;
                return ((this.calcProfit() / this.newPrice) * 100).toFixed(1);
            },
            setTargetMargin(targetMargin) {
                if (this.hpp <= 0) return;
                // Target margin formula: Price = HPP / (1 - margin)
                const rawPrice = this.hpp / (1 - (targetMargin / 100));
                // Round up to nearest thousand (kelipatan 500 / 1000)
                this.newPrice = Math.ceil(rawPrice / 500) * 500;
            }
         }">
        
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-gray-100 pb-4 mb-5">
            <div>
                <h3 class="font-bold text-gray-900 text-base flex items-center space-x-2">
                    <svg class="w-5 h-5 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    <span>Penentuan Harga Jual & Simulasi Keuntungan Bersih (BOM)</span>
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">
                    Tentukan harga jual menu di sini berdasarkan kalkulasi HPP bahan baku dan target keuntungan restoran / coffee shop.
                </p>
            </div>

            <!-- F&B Standards Mini Pill -->
            <div class="px-3.5 py-1.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 flex items-center space-x-2">
                <svg class="w-4 h-4 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span><strong>Standar Coffee Shop:</strong> Margin Laba Kotor ideal <strong>65% - 80%</strong> (Food Cost 20% - 35%)</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            
            <!-- Quick Preset Target Buttons (Left 5 Cols) -->
            <div class="lg:col-span-5 space-y-2.5">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Pilih Target Margin Rekomendasi:
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="setTargetMargin(50)"
                            class="px-3 py-2 rounded-xl border border-gray-200 text-left hover:border-[#7A0C16] hover:bg-red-50/50 transition">
                        <div class="text-xs font-bold text-gray-900">50% Margin</div>
                        <div class="text-[10px] text-gray-500">Standar Minimal F&B</div>
                    </button>

                    <button type="button" @click="setTargetMargin(65)"
                            class="px-3 py-2 rounded-xl border border-blue-200 bg-blue-50/30 text-left hover:border-blue-500 hover:bg-blue-50 transition">
                        <div class="text-xs font-bold text-blue-900">65% Margin</div>
                        <div class="text-[10px] text-blue-600">Standar Kafe Populer</div>
                    </button>

                    <button type="button" @click="setTargetMargin(75)"
                            class="px-3 py-2 rounded-xl border border-emerald-200 bg-emerald-50/30 text-left hover:border-emerald-500 hover:bg-emerald-50 transition">
                        <div class="text-xs font-bold text-emerald-900">75% Margin ★</div>
                        <div class="text-[10px] text-emerald-600">Target Ideal Coffee Shop</div>
                    </button>

                    <button type="button" @click="setTargetMargin(80)"
                            class="px-3 py-2 rounded-xl border border-purple-200 bg-purple-50/30 text-left hover:border-purple-500 hover:bg-purple-50 transition">
                        <div class="text-xs font-bold text-purple-900">80% Margin</div>
                        <div class="text-[10px] text-purple-600">Premium / High Profit</div>
                    </button>
                </div>
            </div>

            <!-- Form Penentuan Harga Jual (Right 7 Cols) -->
            <div class="lg:col-span-7 bg-gray-50/80 p-4.5 rounded-2xl border border-gray-200">
                <form method="POST" action="{{ route('admin.recipes.update-price', $menu->id) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                                Harga Jual (Rp) *
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-xs font-bold text-gray-500">Rp</span>
                                <input type="number" step="100" name="harga" x-model.number="newPrice" required
                                       class="w-full pl-9 pr-3 py-2 border rounded-xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-[#7A0C16] focus:outline-none bg-white">
                            </div>
                        </div>

                        <!-- Real-time Result Simulator -->
                        <div class="p-2.5 bg-white border border-gray-200 rounded-xl space-y-1">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-gray-500">Laba Bersih/Porsi:</span>
                                <strong class="text-emerald-700 font-bold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(calcProfit())"></strong>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-gray-500">Margin Keuntungan:</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-extrabold"
                                      :class="calcMargin() >= 70 ? 'bg-emerald-100 text-emerald-800' : (calcMargin() >= 50 ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800')"
                                      x-text="calcMargin() + '%'">
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2">
                        <button type="submit" 
                                class="px-5 py-2.5 bg-[#7A0C16] hover:bg-[#5E0911] text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center space-x-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            <span>Simpan & Terapkan Harga Jual Baru</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Form Tambah / Update Bahan Baku ke Resep -->
        <div class="glass-panel p-6 rounded-2xl border border-gray-100 space-y-4 h-fit">
            <h3 class="font-bold text-gray-900 text-lg border-b pb-3 flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                <span>Tambah Bahan Baku</span>
            </h3>

            <form method="POST" action="{{ route('admin.recipes.store', $menu->id) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Bahan Baku *</label>
                    <select name="ingredient_id" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none bg-gray-50">
                        <option value="">-- Pilih Bahan Baku --</option>
                        @foreach($ingredients as $ing)
                            <option value="{{ $ing->id }}">
                                {{ $ing->nama_bahan }} (Stok Tersedia: {{ $ing->formatted_stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Dibutuhkan (Per 1 Porsi) *</label>
                    <input type="number" step="0.01" name="jumlah_dibutuhkan" placeholder="Contoh: 18 (gram) atau 150 (ml)" required class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                    <span class="text-[11px] text-gray-400 mt-1 block">Pastikan menggunakan satuan ukuran yang sesuai dengan bahan baku.</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="catatan" placeholder="Contoh: Direbus dulu, Takaran pas" class="w-full px-3 py-2 border rounded-xl text-sm focus:ring-2 focus:ring-[#7A0C16] focus:outline-none">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#7A0C16] hover:bg-[#5E0911] text-white text-sm font-semibold shadow-md transition">
                    + Simpan Bahan ke Resep
                </button>
            </form>
        </div>

        <!-- Right: Tabel Komposisi Resep Saat Ini -->
        <div class="lg:col-span-2 glass-panel rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
            <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-bold text-gray-900 text-sm">Komposisi Bahan Baku Terdaftar (1 Porsi)</h3>
                <span class="text-xs text-gray-500 font-medium">{{ $menu->recipeItems->count() }} Bahan Baku</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-white text-gray-500 font-semibold border-b border-gray-100">
                        <tr>
                            <th class="py-3 px-4">Nama Bahan Baku</th>
                            <th class="py-3 px-4 text-center">Satuan</th>
                            <th class="py-3 px-4 text-right">Dibutuhkan / Porsi</th>
                            <th class="py-3 px-4 text-right">Stok Gudang</th>
                            <th class="py-3 px-4 text-right">Est. Biaya Bahan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse($menu->recipeItems as $recipe)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="py-3 px-4">
                                    <span class="font-semibold text-gray-900 block">{{ $recipe->ingredient ? $recipe->ingredient->nama_bahan : 'Bahan Dihapus' }}</span>
                                    @if($recipe->catatan)
                                        <span class="text-xs text-gray-400 block">{{ $recipe->catatan }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center text-xs font-medium text-gray-500">
                                    {{ $recipe->ingredient ? $recipe->ingredient->satuan : '-' }}
                                </td>
                                <td class="py-3 px-4 text-right font-bold text-[#7A0C16]">
                                    {{ (float)$recipe->jumlah_dibutuhkan == floor($recipe->jumlah_dibutuhkan) ? number_format($recipe->jumlah_dibutuhkan, 0, ',', '.') : number_format($recipe->jumlah_dibutuhkan, 2, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-right text-xs">
                                    @if($recipe->ingredient)
                                        <span class="{{ $recipe->ingredient->stok <= $recipe->ingredient->stok_minimal ? 'text-amber-600 font-bold' : 'text-gray-600' }}">
                                            {{ $recipe->ingredient->formatted_stok }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right text-xs font-medium text-gray-600">
                                    @if($recipe->ingredient)
                                        Rp {{ number_format($recipe->jumlah_dibutuhkan * $recipe->ingredient->harga_satuan, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <form method="POST" action="{{ route('admin.recipes.destroy', [$menu->id, $recipe->id]) }}" onsubmit="return confirm('Hapus bahan baku dari resep ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition" title="Hapus dari resep">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400">
                                    Belum ada bahan baku yang didaftarkan pada resep menu ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
