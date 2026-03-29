# EugineBill Database Seeders (The Core Data System)

Dokumentasi lengkap untuk arsitektur Seeder Database EugineBill. Arstitektur tabel dan pengujian sudah berbaur secara sistematis dengan sistem Billing ISP skala lanjut.

## 🚀 Cara Menanam Data Basis Sistem & Mock Data

Perintah yang dieksekusi saat deploy agar struktur tabel *(Schema)* Sinkron dengan versi terbaru dari EugineBill:
```bash
# SANGAT DISARANKAN untuk Database Fresh Install!
php artisan migrate:fresh --seed
```

### Eksekusi Parsial Seeder
Jika Anda hanya ingin menyuntik sebagian tabel saja:
```bash
# Menyerbukkan Customer Demo
php artisan db:seed --class=CustomerSeeder

# Mengisi Konfigurasi UID dan Harga Voucher Basic
php artisan db:seed --class=PackageSeeder
```

---

## 🏗️ Struktur Arsitektur Seeder

### 1. Inisialisasi Organisasi (Core Settings)
- **UserSeeder** - Menelurkan data sang Administrator ISP
- **AppSettingSeeder** - Konfigurasi integrasi Mikrotik, UID Format, Nama ISP

### 2. Produk Tagihan & Tarif Paket
- **PackageSeeder** - Katalog Paket (Contoh: "Eugine Fiber 10Mbps", "Gamer 50Mbps") dengan pengikatan Profile Mikrotik.
- **VoucherPricingSeeder** - Harga voucher berdurasi (Internet RT/RW Net).

### 3. Pahlawan Lapangan (Staff & Technician)
- **TechnicianSeeder** - Daftar data petugas instalator. Berperilaku mengakses peta GIS via login Teknisi.
- **CollectorSeeder** - Petugas Penagih yang menarik nota piutang fisik.

### 4. Ekosistem Jaringan GIS Hub (Infrastructure Core)
- **OdpSeeder** - 5 Data Optical Distribution Point (Tiang FO) tersebar dengan bujur dan koordinat presisi. (Kapasitas per kotak ODP tervalidasi).
- **NetworkSegmentSeeder** - Jembatan Segmentasi Lokal area dari BTS 
- **CableRouteSeeder** - Garis Virtual dari koordinat pelanggan menuju Kotak ODP.
- **OnuDeviceSeeder** - Pencatatan daftar Serial Number Modem ONT/ONU ZTE, VSOL, dll.
- **CableMaintenanceLogSeeder** - Log histori perbaikan kabel FO putus core.

### 5. Sistem Kependudukan CRM (Customer Center)
- **CustomerSeeder** - Daftar nasabah berlangganan (Pelanggan) lengkap dengan Data Geografis Map.
- **InvoiceSeeder** - Penciptaan tagihan proforma dan auto-terbayar. Termasuk siklus *Billing Ledger*.

### 6. Ekosistem Mitra & Reseller
- **AgentSeeder**, **AgentBalanceSeeder**, **AgentTransactionSeeder** - Modul Reseller Agen voucher pulsa / internet.
- **VoucherSystem** - Pembuatan kartu kuota dan login rahasia untuk WiFi Hotspot *Plug and Play*.

---

## 🧑‍💻 Hak Akses Dummy Data
Untuk melakukan pengetesan seluruh sudut aplikasi:

### Administrators
- Email: `admin@euginebill.com`
- Password: `password`

### Teknisi Lapangan
- Akun: `budi.tech@euginebill.com` atau `asep.tech@euginebill.com`
- Password: `password`

### Pelanggan Bawaan Seeder 
Klien yang sudah terikat dengan tagihan, UID dan Kotak ODP (Bisa di-cek status penarikan kabel dan jarak Metrikasinya).
- Akun: `081299887766` atau `raditya_01`
- Password: `password`

---

## ⚡ Filosofi Sinkronisasi
Semua urutan seksi File Data telah distandarisasikan di dalam `DatabaseSeeder.php`. Hal ini krusial mengingat adanya sistem *Strict Foreign Key Constraint* di Laravel yang menyatukan seluruh Ekosistem Tagihan kepada Router Multy-NAS, Jaringan GIS, dan Pengaturan Radius.

**Jangan pernah menonaktifkan Foreign Key Check di MySQL/MariaDB Demi Sistem Yang Bersih.**
