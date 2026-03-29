# 🗄️ Database Setup & Restoration

EugineBill dikonfigurasi secara fleksibel untuk menggunakan SQLite (paling mudah) atau MySQL.

---

## 1. Konfigurasi SQLite (Default)
Caranya tinggal buat file database kosong:
1. Pastikan di `.env` sudah di-set:
   ```env
   DB_CONNECTION=sqlite
   ```
2. Buat file `.sqlite`:
   `New-Item -ItemType File -Path database\database.sqlite -Force`

## 2. Migrasi Awal
Jalankan migrasi untuk membuat seluruh skema tabel:
```bash
php artisan migrate:fresh
```

## 3. Restorasi Data (Snapshot)
Jika Anda ingin menyalin data dari backup sebelumnya (Customer, Invoice, Router, dsb), gunakan perintah berikut:
```bash
php artisan db:seed --class=SnapshotSeeder
```
*Catatan: Snapshot ini mengambil data dari `database/seeders/data_snapshot.json` yang sebelumnya kita buat saat proses migrasi project.*

---
*Kembali ke [Halaman Utama](../README.md)*
