# 📈 Monitoring OLT & Status Port (SNMP)

EugineBill mendukung pemantauan perangkat OLT (ZTE, Huawei, dsb.) secara real-time via protokol **SNMP**.

---

## 1. Persetujuan SNMP
Pastikan OLT Anda sudah mengaktifkan fitur SNMP Server dengan **Community Name** (biasanya deault adalah `public`).

## 2. Fitur Utama Monitoring
EugineBill akan terus memantau kesehatan hardware OLT Anda:
*   **FAN Health**: Menampilkan status dan kecepatan putaran kipas OLT.
*   **Temperature**: Pantau suhu mesin agar terhindar dari overheat.
*   **PON Port Status**: Pantau apakah ada Port PON yang mati atau mengalami redaman tinggi.
*   **ONU State**: Tampilkan status pelanggan yang **Online**, **LOS** (Sinyal Putus), **Offline**, maupun **DyingGasp** (Mati Lampu).

## 3. Cara Menghubungkan
1. Pergi ke dashboard **Admin > Settings > OLT**.
2. Masukkan **IP OLT**, **Port (Default 161)**, dan **Community**.
3. Klik **Sync** untuk mulai menarik data port PON dan ONU dari OLT Anda.

---

## 💡 Keunggulan Monitoring! 🦾🚀
Sistem ini menggunakan OID khusus untuk menarik data temperatur dan status port secara akurat tanpa membebani performa prosesor OLT secara berlebihan.

---
*Kembali ke [Halaman Utama](../README.md)*
