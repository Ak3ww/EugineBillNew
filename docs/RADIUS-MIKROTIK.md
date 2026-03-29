# 📡 Integrasi Mikrotik & RADIUS

Integrasi ini memungkinkan Anda mengelola bandwidth, PPPoE/Hotspot, dan isolir otomatis secara langsung.

---

## 1. 🐧 Linux (RADIUS Server)
Di Ubuntu, Anda bisa menginstall FreeRADIUS secara native (`sudo apt install freeradius`) atau via Docker.

## 2. 🪟 Windows (RADIUS Server)
**WAJIB menggunakan Docker**. FreeRADIUS tidak bisa jalan secara *native* di Windows.
1. Masuk ke folder `/docker/radius`.
2. Jalankan perintah:
   ```bash
   docker-compose up -d
   ```
3. Akses port 1812 (Auth) dan 1813 (Acct) akan dibuka untuk menerima koneksi dari Mikrotik.

## 3. Menghubungkan Mikrotik
1. Daftarkan router di dashboard **Admin > Settings > Mikrotik**.
2. Klik tombol **Sync Radius IP** di dashboard untuk "menanamkan" IP RADIUS server ke Mikrotik Anda secara otomatis.
3. Gunakan Secret default `admin` jika Anda menggunakan setup Docker kami.

---
## 💡 Fitur Unggulan: Instant Kick 🦾
Saat pelanggan membayar invoice, sistem tidak lagi menunggu router melakukan session timeout. EugineBill mengirimkan API Command untuk melakukan disconnect seketika (Instant Kick), sehingga pelanggan langsung bisa internetan detik itu juga!

---
*Kembali ke [Halaman Utama](../README.md)*
