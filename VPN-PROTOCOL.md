# 🛡️ Protokol Keamanan & Stabilitas VPN EugineBill

Dokumen ini adalah panduan suci agar koneksi Mikrotik Tegal/Puri ke VPS tetap stabil tanpa membunuh internet pelanggan.

## 🚨 ATURAN EMAS (Anti-Mati-Internet)
Penyebab internet pelanggan down 100% adalah karena Mikrotik mencoba mengirim seluruh traffic pelanggan ke VPS (Routing Hijack).

**PADA MIKROTIK TEGAL (Client):**
1. Buka menu **PPP** -> **Interfaces**.
2. Double click koneksi **L2TP Client**.
3. Tab **Dial Out**.
4. ❌ **HILANGKAN CENTANG** pada kotak `Add Default Route`. 
5. Klik Apply.

---

## 🛠️ Cara Operasional di VPS

### 1. Menjalankan VPN
```bash
docker compose -f docker-compose-vpn.yml up -d
```

### 2. Mengecek Status Koneksi
```bash
docker exec -it euginebill-vpn vpnstatus
```

### 3. Masalah Darurat? (Gunakan Tombol Bom)
Jika internet lapangan mulai berat atau Anda kehilangan akses login Mikrotik:
```bash
bash EMERGENCY-STOP.sh
```

---

## 🔗 Menghubungkan ke EugineBill
Setelah Mikrotik Tegal terkoneksi ke VPN:
1. Cek di Winbox Mikrotik, IP yang didapat dari VPN (biasanya di range `192.168.42.x`).
2. Masukkan IP tersebut ke menu **Config -> NAS/Mikrotik** di Dashboard EugineBill.
3. Gunakan Port API default `8728`.

> [!TIP]
> **Pro-Tip**: Karena Tegal menggunakan ROS v6, jika CPU menyentuh 90-100% saat VPN aktif, segera matikan VPN dan gunakan port forwarding API biasa (jika ada IP Public) atau pindah ke tunnel yang tidak dienkripsi (PPTP - Tidak disarankan tapi ringan).
