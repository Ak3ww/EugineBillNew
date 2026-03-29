# 🚀 EUGINEBILL - Advanced ISP Billing & Management System

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-4.x-38B2AC?style=for-the-badge&logo=tailwind-css)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql)
![CI/CD](https://img.shields.io/badge/CI%2FCD-Ready-2088FF?style=for-the-badge&logo=github-actions)

**EUGINEBILL** adalah platform manajemen ISP dan Tagihan Internet berskala Enterprise yang dikembangkan menggunakan **Laravel 12** dan **Tailwind CSS 4**. Sistem ini dirancang untuk otomasi penuh operasional ISP, mulai dari penagihan otomatis, auto-isolir, integrasi Multi-NAS Mikrotik, hingga sinkronisasi infrastruktur peta GIS secara riil-time.

---

## ✨ Fitur Unggulan Sistem

### 🌐 **Multi-NAS Mikrotik Sync & RADIUS Hub**
Mendukung kendali tersentralisasi ke banyak Router Mikrotik (Multi-NAS) sekaligus dalam satu *dashboard*. 
- **Auto-Provisioning**: Setiap pelanggan yang dibuat secara otomatis akan dilempar ke Router Mikrotik spesifik lengkap dengan IP Pool, Secret PPPoE, dan Firewall.
- **Dual Fallback RADIUS**: Registrasi ke Mikrotik lokal sekaligus integrasi ke FreeRADIUS Server untuk menjamin keamanan koneksi otentikasi.
- **Auto-Isolir & Reactivation**: Isolir otomatis dari sistem ke NAS jika tagihan menunggak, dan terbuka kembali seketika saat pelanggan lunas.

### 🗺️ **GIS Infrastructure Hub (Peta ODP Cerdas)**
Dilengkapi *Geographic Information System (GIS)* cerdas berbasis **Leaflet.js** untuk pemetaan dan pemisahan kapasitas jaringan tiang ODP Anda secara visual.
- **Visual Mapping**: Teknisi dapat menarik garis (kabel tiang) dan mendapatkan jarak *meter* secara otomatis di atas peta satelit.
- **Port Auto-Reclaim**: Sistem cerdas yang akan otomatis menambahkan kapasitas "Port Terpakai" ketika teknisi menambatkan pelanggan ke ODP, dan membebaskannya (*decrement*) ketika kabel pelanggan dihapus.
- **Crosshair Focus System**: Fitur navigasi pintar yang menembak koordinat ODP tanpa teknisi harus kesulitan mencari titik di dalam kota.

### 👤 **Customer CRM & UID System**
Sistem identifikasi (*Unique ID System*) untuk merapikan ribuan pelanggan tanpa tumpang tindih nama.
- Tagihan per-pelanggan terorganisir di dalam *Billing Ledger*.
- **Sistem Status Realtime**: Aktif, Suspended (Isolir), dan Grace Period.
- Notifikasi terhubung ke WhatsApp dan Telegram Gateway saat proses penagihan berjalan.
- **Wipe-Out Protocol**: Ketika pelanggan dihapus, maka sistem *backend* EugineBill akan memerintahkan Router Mikrotik untuk menghapus PPPoE pelanggan secara otomatis agar tidak ada *Ghost Users*.

### 🎨 **Enterprise Glassmorphism UI/UX**
Re-design antarmuka spektakuler di kelas aplikasi Enterprise Saas.
- Didukung oleh kombinasi warna *Indigo*, *Amber*, dan komponen *Glass UX* super responsif.
- Komponen *Global Asynchronous Layout* (Loading Spinner menawan untuk meminimalkan jeda klik gila).
- Komponen pintar seperti **Toast**, **Commander Palette**, dan **SweetAlert2** disebarkan merata tanpa *page reload*.

---

## 🚀 Instalasi & Setup Lokal / Deployment

### Prasyarat:
- PHP >= 8.4
- Node.js >= 20.x & NPM
- MySQL >= 8.0 atau MariaDB
- Composer 2.x

### Langkah-langkah Setup:

1. **Unduh Repositori & Masuk ke Folder Proyek**
   ```bash
   git clone https://github.com/ORGANIZATION/EugineBill.git
   cd EugineBill
   ```

2. **Install Semua Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Salin Environment & Bangkitkan Key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   Buat atau sesuaikan database `euginebill` di MySQL/HeidiSQL/PhpMyAdmin. Kemudian ubah parameter berikut di dalam file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=euginebill
   DB_USERNAME=root
   DB_PASSWORD=secret
   ```

5. **Lakukan Migrasi Besar & Injeksi Data Dasar**
   *(Sangat Penting!)* Perintah ini akan memasukkan *table schema* lengkap dan memasukkan data otomatis seperti daftar Admin, Profil Harga Voucher, Daftar Router Dummy, sampai riwayat tagihan fiktif agar aplikasi siap untuk dieksplorasi.
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Bangun Aset Frontend & Nyalakan Server**
   ```bash
   # Build kompilasi CSS & JS
   npm run build
   
   # Nyalakan server bawaan Laravel
   php artisan serve
   ```
   **Atau untuk fase development (Hot-Reload):**
   ```bash
   npm run dev
   ```

*EugineBill akan bersenandung di* `http://localhost:8000`

---

## 🔌 Integrasi Layanan (Payment Gateway & Notifikasi)

EugineBill mendukung penuh integrasi otomatisasi penagihan melalui Midtrans/Xendit dan pengiriman notifikasi/Invoice via Telegram dan WhatsApp Gateway. 

Untuk menghindari kerumitan modifikasi *source code*, pengaturannya telah didesain melalui 2 pintu:

**1. Konfigurasi Level Environment (`.env`)**
Anda bebas mengatur kredensial API utama langsung dari `.env`:
```env
# Integrasi WhatsApp Gateway (Unofficial/Fonnte/Wablas)
WHATSAPP_API_URL=http://localhost:3001
WHATSAPP_API_KEY=your_wa_api_key

# Integrasi Telegram Bot (Untuk Alert Teknisi/Isolir)
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_CHAT_ID=your_chat_id

# Midtrans Payment Gateway
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
MIDTRANS_IS_PRODUCTION=false
```

**2. Sinkronisasi via GUI (Administrator Panel)**
Karena aplikasi telah mengaplikasikan `IntegrationSettingsSeeder`, Anda bahkan tidak perlu membuka `.env` untuk mengganti *API Key*. 
Cukup masuk sebagai **Administrator** -> menu **Sistem Konfigurasi** -> **Integrasi Pihak Ketiga**. 
Perubahan *API Key* di layar UI akan otomatis menyinkronkan metode eksekusi ke *Gateway* secara seketika (*Hot-Swap*)!

---

## 🛡️ Default Portal Eksplorasi
Pintu sistem EugineBill diklasifikasikan ke beberapa *Gateway Role*. Secara default Anda dapa masuk menggunakan akun ini:

| Portal | URL Login | Default Akun | Password Default |
|--------|-----------|--------------|------------------|
| **Administrator** | `/login` / `/admin/login` | `admin@euginebill.com` | `password` |
| **Teknisi Map** | `/technician/login` | `asep.tech@euginebill.com` | `password` |
| **Customer Area** | `/customer/login` | `081299887766` | `password` |

*(Detail *Data Seeders* secara penuh dapat Anda lihat di file `database/seeders/README.md`)*

---

## 🛠️ Stack Teknologi Bawah Cangkang
- **Backend:** Laravel 12.x, PHP 8.4, RouterOS Mikrotik API
- **Database:** Relational MySQL & Redis Session Driver *(Optional)*
- **Frontend Ecosystem:** TailwindCSS v4, Vite, AlpineJS, LeafletJS, Lucide Icons

---

### Persembahan Dari 
**EugineBill Engineering Team**  
*The Open-Source Gateway to Advanced Automation!*
