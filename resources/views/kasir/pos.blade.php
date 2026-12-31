@extends('layouts.namdu')

@section('header_title', 'POS Pemesanan Kasir')

@section('content')
<div class="h-full flex flex-col lg:flex-row gap-6" x-data="posApp()" x-init="initPos()">
    
    <!-- Left Column: Menu Catalog -->
    <div class="flex-grow space-y-6">
        <!-- Category Filters -->
        <div class="flex space-x-2 overflow-x-auto pb-2 scrollbar-none">
            <button @click="selectedCategory = ''"
                    :class="selectedCategory === '' ? 'bg-[#7A0C16] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                Semua
            </button>
            <template x-for="cat in categories" :key="cat.id">
                <button @click="selectedCategory = cat.id"
                        :class="selectedCategory === cat.id ? 'bg-[#7A0C16] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition" x-text="cat.nama_kategori">
                </button>
            </template>
        </div>

        <!-- Menus Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 max-h-[70vh] overflow-y-auto pr-1">
            <template x-for="menu in filteredMenus" :key="menu.id">
                <div @click="addToCart(menu)" 
                     class="glass-panel hover:border-[#7A0C16]/30 p-3 rounded-2xl flex flex-col justify-between space-y-3 cursor-pointer hover:scale-[1.02] transition duration-200 shadow-sm">
                    
                    <div class="w-full h-24 bg-gray-50 rounded-xl overflow-hidden relative border border-gray-200">
                        <template x-if="menu.gambar">
                            <img :src="'/storage/' + menu.gambar" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!menu.gambar">
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            </div>
                        </template>
                        <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded text-[9px] font-bold text-white shadow-sm"
                              :class="menu.stok <= 0 || menu.status === 'habis' ? 'bg-rose-700' : (menu.stok <= 5 || menu.status === 'menipis' ? 'bg-amber-600' : 'bg-gray-900/80')"
                              x-text="menu.stok <= 0 || menu.status === 'habis' ? 'Habis' : (menu.stok <= 5 ? 'Sisa ' + menu.stok : 'Stok: ' + menu.stok)"></span>
                    </div>

                    <div>
                        <h4 class="font-bold text-gray-900 text-xs truncate" x-text="menu.nama_menu"></h4>
                        <span class="text-xs font-extrabold text-[#7A0C16] mt-1 block" x-text="'Rp ' + formatRupiah(menu.harga)"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Right Column: POS Cashier checkout calculator -->
    <div class="w-full lg:w-96 glass-panel rounded-3xl p-5 border border-gray-200/70 shadow-sm flex flex-col justify-between max-h-[85vh] overflow-y-auto">
        <div class="space-y-4">
            <h3 class="font-bold text-sm text-gray-900 border-b border-gray-200 pb-2 flex items-center space-x-2">
                <svg class="w-5 h-5 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                <span>Detail Transaksi POS</span>
            </h3>

            <!-- Cart Items list -->
            <div class="space-y-2.5 max-h-[22vh] overflow-y-auto pr-1">
                <template x-for="item in cart" :key="item.id">
                    <div class="p-2.5 bg-gray-50 rounded-xl border border-gray-200 space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="min-w-0 pr-2">
                                <h4 class="text-xs font-bold text-gray-900 truncate" x-text="item.name"></h4>
                                <span class="text-[10px] text-[#7A0C16] font-bold" x-text="'Rp ' + formatRupiah(item.price)"></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button type="button" @click="decrementItem(item.id)" class="w-5 h-5 text-xs text-gray-700 bg-white border border-gray-300 hover:bg-gray-100 rounded flex items-center justify-center font-bold shadow-sm">-</button>
                                <span class="text-xs text-gray-900 font-bold w-4 text-center" x-text="item.qty"></span>
                                <button type="button" @click="incrementItem(item.id, item.max)" class="w-5 h-5 text-xs text-gray-700 bg-white border border-gray-300 hover:bg-gray-100 rounded flex items-center justify-center font-bold shadow-sm">+</button>
                            </div>
                        </div>
                        <input type="text" x-model="item.note" maxlength="255"
                               placeholder="Catatan menu ini (opsional)..."
                               class="w-full bg-white border border-gray-200 rounded-lg py-1 px-2 text-[11px] text-gray-800 placeholder-gray-400 focus:border-[#7A0C16] focus:ring-0">
                    </div>
                </template>
                <template x-if="cart.length === 0">
                    <div class="text-center py-8 text-gray-400 text-xs font-medium">Pilih menu di samping untuk menambahkan.</div>
                </template>
            </div>

            <!-- Transaction Form -->
            <form action="{{ route('kasir.pos.store') }}" method="POST" class="space-y-3.5 pt-2 border-t border-gray-200">
                @csrf
                <input type="hidden" name="cart_items" :value="JSON.stringify(cart)">

                <!-- Order Type -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Tipe Pesanan</label>
                    <div class="grid grid-cols-2 gap-2 p-1 bg-gray-100 border border-gray-200 rounded-xl">
                        <button type="button" @click="tipePesanan = 'dine_in'" 
                                :class="tipePesanan === 'dine_in' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-1.5 text-xs rounded-lg transition duration-200">
                            Dine In (Meja)
                        </button>
                        <button type="button" @click="tipePesanan = 'takeaway'" 
                                :class="tipePesanan === 'takeaway' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-1.5 text-xs rounded-lg transition duration-200">
                            Takeaway
                        </button>
                    </div>
                    <input type="hidden" name="tipe_pesanan" :value="tipePesanan">
                </div>

                <!-- Table Dropdown for Dine-In -->
                <div x-show="tipePesanan === 'dine_in'" x-transition class="space-y-2">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Meja Kosong</label>
                        <select name="table_id" :required="tipePesanan === 'dine_in'"
                                class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                            <option value="">-- Pilih Meja --</option>
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}">{{ $table->nomor_meja }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Konsumen (Atas Nama)</label>
                        <input type="text" name="nama_pemesan" placeholder="Masukkan nama pemesan..."
                               class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                    </div>
                </div>

                <!-- Takeaway customer name input -->
                <div x-show="tipePesanan === 'takeaway'" x-transition>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Konsumen (Walk-In)</label>
                    <input type="text" name="nama_penerima" :required="tipePesanan === 'takeaway'" placeholder="Masukkan nama..."
                           class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <!-- Payment Method -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Metode Bayar</label>
                    <div class="grid grid-cols-3 gap-2 p-1 bg-gray-100 border border-gray-200 rounded-xl">
                        <button type="button" @click="metodeBayar = 'tunai'" 
                                :class="metodeBayar === 'tunai' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-1.5 text-xs rounded-lg transition duration-200">
                            Tunai (Cash)
                        </button>
                        <button type="button" @click="metodeBayar = 'qris'; uangBayar = totalPrice" 
                                :class="metodeBayar === 'qris' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-1.5 text-xs rounded-lg transition duration-200">
                            QRIS
                        </button>
                        <button type="button" @click="metodeBayar = 'debit'; uangBayar = totalPrice" 
                                :class="metodeBayar === 'debit' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-1.5 text-xs rounded-lg transition duration-200">
                            Debit
                        </button>
                    </div>
                    <input type="hidden" name="metode_bayar" :value="metodeBayar">
                </div>

                <!-- Cash input -->
                <div x-show="metodeBayar === 'tunai'">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Uang Tunai Diterima (IDR)</label>
                    <input type="number" name="uang_bayar" x-model.number="uangBayar" :required="metodeBayar === 'tunai'" :min="metodeBayar === 'tunai' ? totalPrice : 0"
                           class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <div x-show="metodeBayar !== 'tunai'" class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-800 font-medium">
                    Pembayaran non-tunai (<span class="uppercase font-bold" x-text="metodeBayar"></span>) diproses sesuai nominal total belanja.
                </div>

                <!-- Live change calculator -->
                <div class="p-3 bg-gray-50 border border-gray-200 rounded-xl text-xs space-y-1.5 text-gray-700">
                    <div class="flex justify-between">
                        <span>Total Belanja</span>
                        <span class="font-bold text-gray-900" x-text="'Rp ' + formatRupiah(totalPrice)"></span>
                    </div>
                    <div class="flex justify-between text-sm pt-1.5 border-t border-gray-200">
                        <span class="font-bold text-gray-700">Uang Kembalian</span>
                        <span class="font-black text-emerald-700" x-text="'Rp ' + formatRupiah(kembalian)"></span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" :disabled="cart.length === 0 || (metodeBayar === 'tunai' && uangBayar < totalPrice)"
                        :class="cart.length === 0 || (metodeBayar === 'tunai' && uangBayar < totalPrice) ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-[#7A0C16] text-white hover:bg-[#5E0911] shadow-sm'"
                        class="w-full py-3 rounded-xl text-xs font-bold transition duration-200 flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    <span>Proses Order POS</span>
                </button>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function posApp() {
    return {
        categories: [],
        menus: [],
        selectedCategory: '',
        cart: [],
        tipePesanan: 'takeaway',
        metodeBayar: 'tunai',
        uangBayar: 0,
        totalCount: 0,
        totalPrice: 0,

        initPos() {
            // Retrieve categories and menus passed from Laravel safely
            this.categories = @js($categories);
            this.menus = @js($menus);
        },

        get filteredMenus() {
            if (this.selectedCategory === '') {
                return this.menus;
            }
            return this.menus.filter(m => m.category_id == this.selectedCategory);
        },

        get kembalian() {
            if (!this.uangBayar || this.uangBayar < this.totalPrice) {
                return 0;
            }
            return this.uangBayar - this.totalPrice;
        },

        addToCart(menu) {
            const item = this.cart.find(i => i.id === menu.id);
            if (item) {
                if (item.qty < menu.stok) {
                    item.qty++;
                }
            } else {
                this.cart.push({
                    id: menu.id,
                    name: menu.nama_menu,
                    price: menu.harga,
                    qty: 1,
                    max: menu.stok,
                    note: ''
                });
            }
            this.recalculate();
        },

        incrementItem(id, max) {
            const item = this.cart.find(i => i.id === id);
            if (item && item.qty < max) {
                item.qty++;
                this.recalculate();
            }
        },

        decrementItem(id) {
            const itemIndex = this.cart.findIndex(i => i.id === id);
            if (itemIndex > -1) {
                const item = this.cart[itemIndex];
                item.qty--;
                if (item.qty <= 0) {
                    this.cart.splice(itemIndex, 1);
                }
                this.recalculate();
            }
        },

        recalculate() {
            this.totalCount = this.cart.reduce((sum, item) => sum + item.qty, 0);
            this.totalPrice = this.cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        },

        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }
    }
}
</script>
@endsection
