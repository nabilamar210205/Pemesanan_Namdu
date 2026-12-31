# Sistem Pemesanan Mandiri Dine-In QR Code & POS Real-Time — Namdu Coffee & Eatery

Aplikasi web terpadu untuk pemesanan mandiri (*self-ordering dine-in*) berbasis **QR Code** dan **Point of Sale (POS) Real-Time** menggunakan **Laravel 13**, **MySQL**, dan **Laravel Reverb (WebSocket)**. Dikembangkan untuk mengatasi antrean kasir, memisahkan alur produksi dapur & bar secara instan, serta menyediakan pemantauan okupansi meja dan pelaporan penjualan otomatis.

## Fitur Utama (6 Peran Pengguna)

- **Pelanggan (Guest / QR Self-Order):** Pemindaian QR Code meja bertoken (`table_token`) dengan proteksi *anti-IDOR*, penjelajahan menu, catatan khusus per item, serta pelacakan status pesanan 4 tahap secara *real-time* tanpa *reload*.
- **Kasir (POS & Struk Thermal):** Verifikasi pesanan QR, transaksi POS langsung (*Dine-In* & *Takeaway*), pembayaran multi-metode (**Tunai**, **QRIS**, **Debit**), pengaturan printer, dan cetak otomatis (*auto-print*) struk thermal 58 mm via **USB** maupun **Bluetooth (COM/SPP & BLE)**.
- **Kitchen & Bar:** Pemisahan antrean produksi secara otomatis setelah pembayaran lunas (*Food/Snack* ke Kitchen, *Coffee/Non-Coffee* ke Bar) dengan pembaruan status instan melalui Laravel Reverb.
- **Host:** Pemantauan status okupansi meja (*Kosong* / *Terisi*) secara *real-time*.
- **Admin / Head Bar:** Manajemen data master (pengguna, kategori, menu, meja + generator QR Code), pengelolaan resep bahan baku (*Bill of Materials* / HPP & log stok otomatis), analitik laba bersih, serta ekspor laporan penjualan berzona waktu WIB ke **PDF** dan **Excel**.

## Teknologi yang Digunakan

- **Backend:** PHP 8+, Laravel 13, Laravel Reverb (WebSocket), Role-Based Access Control (RBAC)
- **Frontend:** Blade, Tailwind CSS, JavaScript (ES6+), Vite, Web Serial API & Web Bluetooth API (ESC/POS)
- **Database:** MySQL
- **Keamanan:** Proteksi *anti-IDOR* `table_token`, *session ownership check*, dan *rate limiting* (`throttle`)

## Instalasi & Menjalankan Secara Lokal

1. **Clone repositori & masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/nabilamar210205/Pemesanan_Namdu.git
   cd Pemesanan_Namdu
   ```

2. **Install dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Konfigurasi environment & database:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi database MySQL dan konfigurasi Reverb pada file `.env`, lalu jalankan migrasi & seeder:
   ```bash
   php artisan migrate --seed
   ```

4. **Jalankan server aplikasi & WebSocket Reverb:**
   ```bash
   php artisan serve
   php artisan reverb:start
   ```

## Pengembang

**Nabil Amar Abiyyi** — Teknologi Rekayasa Perangkat Lunak, Politeknik Enjinering Indorama  
- GitHub: [github.com/nabilamar210205](https://github.com/nabilamar210205)  
- LinkedIn: [linkedin.com/in/nabil-amar-abiyyi-101125304](https://www.linkedin.com/in/nabil-amar-abiyyi-101125304)
