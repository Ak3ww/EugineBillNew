# 🟢 WhatsApp Gateway (Fusion WAGateway)

EugineBill menyertakan sebuah microservice Node.js yang berfungsi sebagai gateway pengiriman pesan otomatis (Notifikasi Tagihan, Voucher ke Pelanggan, dsb.).

---

## 1. Instalasi Node.js
Microservice ini berada di folder `/wagateway`. Pastikan Anda sudah menginstal Node.js di komputer/server Anda.

## 2. Cara Menjalankan
1. Masuk ke folder microservice:
   ```bash
   cd wagateway
   ```
2. Instal dependencies (Baileys/Express/Telegraf):
   ```bash
   npm install
   ```
3. Mulai aplikasi:
   ```bash
   node index.js
   ```

## 3. Menghubungkan WhatsApp
1. Setelah dijalankan, sebuah **QR Code** akan muncul di terminal.
2. Buka aplikasi WhatsApp di HP Anda (Settings > Linked Devices).
3. Scan QR Code tersebut. Jika berhasil, terminal akan menampilkan pesan: `✅ WhatsApp Gateway Connected!`.

---

## 💡 Konfigurasi Laravel
Agar EugineBill bisa mengirim pesan, set konfigurasi `.env` Anda seperti ini:
```env
WHATSAPP_API_URL=http://localhost:3001
WHATSAPP_API_KEY=null  # Kosongkan karena kita pakai self-hosted gateway
WHATSAPP_SENDER=628xxxxxxx  # Nomor pengirim Anda
WHATSAPP_ENABLED=true
```

Sistem kita mengemulasi API Fonnte, sehingga Anda tidak perlu berlangganan pihak ketiga apa pun! 🦾🚀

---
*Kembali ke [Halaman Utama](../README.md)*
