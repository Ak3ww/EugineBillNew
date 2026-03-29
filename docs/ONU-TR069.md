# 🔌 Manajemen ONU / ONT Jarak Jauh (TR-069)

EugineBill memiliki fitur untuk mengelola ONU milik pelanggan secara jarak jauh melalui protokol **TR-069** (menggunakan **GenieACS**).

---

## 1. Persyaratan
Pastikan Anda sudah menginstal **GenieACS** di server Anda (biasanya port 7557).

## 2. Hubungkan ke EugineBill
Daftarkan GenieACS di dashboard **Admin > Settings > Integrations > GenieACS**:
*   **Api Url**: `http://localhost:7557` (Sesuaikan)
*   **Username**: `admin`
*   **Password**: [Sesuaikan dengan admin password GenieACS Anda]

## 3. Fitur Utama
*   **Reboot & Reset**: Reboot ONU atau Factory Reset jika pelanggan mengalami kendala koneksi.
*   **WiFi Setup**: Ganti SSID dan Password pelanggan secara *remote* lewat dashboard EugineBill (tanpa harus buka WebGUI ONU).
*   **Firmware Update**: Jika perangkat mendukung, Anda bisa mengunggah file firmware baru dan melakukan upgrade massal.
*   **Monitoring Sinyal**: Pantau TX/RX power pelanggan untuk memastikan redaman mereka tetap dalam batas normal.

---

## 💡 Tips Monitoring! 🦾
Sistem ini menggunakan NBI (Northbound Interface) GenieACS untuk berbicara dengan database perangkat. Semua sinkronisasi terjadi secara real-time.

---
*Kembali ke [Halaman Utama](../README.md)*
