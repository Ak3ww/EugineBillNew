# 🗺️ Dokumentasi Atlas: Integrasi EugineBill

Project ini adalah sistem manajemen ISP yang sangat kaya fitur. Berikut adalah daftar integrasi utama dan cara konfigurasinya:

---

## 1. 🟢 WhatsApp Gateway (Fusion WAGateway)
EugineBill menggunakan microservice Node.js yang mengemulasi API Fonnte.
*   **Lokasi**: Folder `/wagateway`
*   **Teknologi**: Node.js + `@whiskeysockets/baileys`
*   **Instalasi**:
    ```bash
    cd wagateway
    npm install
    node index.js
    ```
*   **Cara Pakai**: Scan QR code yang muncul di terminal. Atur `WHATSAPP_API_URL` di `.env` Laravel ke `http://localhost:3001`.

## 2. 📡 Mikrotik & RADIUS
Integrasi untuk manajemen bandwidth, isolir otomatis, dan login WiFi/PPPoE.
*   **FreeRADIUS**: Berjalan di Docker (folder `/docker/radius`).
*   **Auto-NAS**: Setiap Mikrotik yang didaftarkan di dashboard akan otomatis masuk ke tabel `nas` RADIUS.
*   **Instant Kick**: Saat pelanggan membayar invoice, sistem memanggil API Mikrotik untuk melakukan "kick" (disconnect) agar pelanggan langsung bisa internetan tanpa nunggu session timeout.

## 3. 🔌 GenieACS (TR-069)
Manajemen ONU/ONT jarak jauh.
*   **Fitur**: Reboot, Factory Reset, Ganti SSID/Password WiFi, Pantau Sinyal Optik, Upgrade Firmware.
*   **Konfigurasi**: Atur URL dan akun GenieACS di menu **Integrasi > GenieACS**.

## 4. 📈 OLT & SNMP Monitoring
Monitoring hardware OLT (ZTE/Huawei/dll).
*   **Fitur**: Cek status port PON, suhu FAN, dan status ONU (Online/LOS/DyingGasp) secara real-time via SNMP.
*   **Konfigurasi**: Daftarkan OLT dengan IP dan SNMP Community (biasanya `public`).

## 5. 💳 Payment Gateway
Mendukung pembayaran otomatis via:
*   **Midtrans**: (Virtual Account, QRIS, GoPay).
*   **Xendit**: (E-Wallet, VA).
*   **Duitku**: (Berbagai metode pembayaran lokal).

## 6. 📊 Accounting & CRM Sync
*   **Accounting**: Mendukung sinkronisasi ke sistem akuntansi (seperti Accurate/Onetap).
*   **CRM**: Sinkronisasi data pelanggan untuk manajemen sales yang lebih rapi.

---

### 📝 Catatan Penting untuk Developer
Lakukan perintah berikut setelah instalasi awal:
1. `php artisan migrate`
2. `php artisan db:seed --class=SnapshotSeeder` (Untuk mengembalikan data dari backup)
3. Jalankan `wagateway` (node index.js) agar notifikasi WhatsApp aktif.
4. Jalankan `docker-compose up -d` di folder `/docker/radius` agar RADIUS aktif.

---
*Dokumentasi ini dibuat untuk memudahkan serah terima project EugineBill.*
