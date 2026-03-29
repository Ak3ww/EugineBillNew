# 🛡️ PANDUAN PELUNCURAN SSTP VPN (Mikrotik)

Dokumen ini memandu Anda menghubungkan Mikrotik ke VPS secara stabil menggunakan protokol **SSTP** melalui **Port 444** (untuk menghindari konflik dengan Web Panel).

---

## 🛠️ TAHAP 1: Persiapan VPS
Pastikan Docker sudah berjalan, lalu eksekusi script setup:
```bash
sudo bash SETUP-SSTP.sh
```
*Script ini akan otomatis mengkonfigurasi Container SSTP Server dan CA Certificate.*

---

## 🛠️ TAHAP 2: Instalasi CA Certificate di Mikrotik
SSTP mewajibkan verifikasi sertifikat agar jalur data terenkripsi sempurna.
1. Download file `/var/www/euginebill/vpn/sstp/certs/ca.crt` dari VPS.
2. Buka Winbox -> Menu **Files** -> **Upload** file `ca.crt`.
3. Buka menu **System** -> **Certificates** -> Klik **Import**.
4. Pilih `ca.crt`, klik **Import**.
5. Pastikan muncul flag **`T`** (Trusted) pada sertifikat tersebut.

---

## 🛠️ TAHAP 3: Konfigurasi SSTP Client
1. Buka menu **PPP** -> **Interfaces** -> Klik **Add (+)** -> **SSTP Client**.
2. **Tab Dial Out**:
    - **Connect To**: `IP-VPS-ANDA`
    - **Port**: `444` (Bukan 443!)
    - **Certificate**: Pilih `ca.crt_0` (Hasil import tadi).
    - **User**: `mikrotik_node`
    - **Password**: `euginebill_vpn_pass`
    - ❌ **HAPUS** centang `Add Default Route` (Agar internet lokal tidak putus).
    - ✅ **CENTANG** `Verify Server Certificate`.
3. Klik **Apply**. Status harus menunjukkan **"connected"**.

---

## 🛠️ TAHAP 4: Aktivasi di Dashboard EugineBill
1. Masuk ke **Network -> Router Management**.
2. Klik **Edit** pada router yang ingin dihubungkan.
3. Masukkan **VPN Tunnel IP** (Default: `192.168.100.2`, `100.3`, dst).
4. Lihat pada **Link Matrix**, pastikan indikator VPN menyala (Hijau).
5. Klik tombol **DEPLOY_POLICY** untuk menyinkronkan RADIUS & Netwatch secara otomatis via jalur VPN (`192.168.100.1`).

---

## 🚨 Protokol Darurat (Emergency)
Jika terjadi kendala jaringan atau VPN menyebabkan loopback:
```bash
cd /var/www/euginebill && bash EMERGENCY-STOP.sh
```
*Gunakan aplikasi Termius atau JuiceSSH dari HP Anda untuk mematikan VPN secara instan.*
