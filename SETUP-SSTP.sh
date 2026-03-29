#!/bin/bash
# =================================================================
# 🛡️ EUGINEBILL SSTP AUTO-SETUP
# Perintah ini akan:
# 1. Membuat folder /vpn/sstp/certs
# 2. Membuat Self-Signed Certificate (CA & Server)
# 3. Menghapus Container lama (jika ada)
# 4. Menjalankan Docker Compose SSTP
# =================================================================

# 1. Bersihkan sisa-sisa lama
echo "🧹 Membersihkan sisa instalasi lama..."
docker stop euginebill-sstp 2>/dev/null
docker rm euginebill-sstp 2>/dev/null

# 2. Siapkan Folder
mkdir -p vpn/sstp/certs
cd vpn/sstp/certs

# 3. Generate Certificate (.crt & .key)
echo "🔑 Membuat Sertifikat SSL (Self-Signed)..."
openssl genrsa -out ca.key 2048
openssl req -new -x509 -days 3650 -key ca.key -out ca.crt -subj "/CN=EugineBill-CA"

openssl genrsa -out server.key 2048
openssl req -new -key server.key -out server.csr -subj "/CN=euginebill"
openssl x509 -req -days 3650 -in server.csr -CA ca.crt -CAkey ca.key -set_serial 01 -out server.crt

# Gabungkan untuk server (SSTP Server butuh full chain)
cat server.crt server.key > server.pem

# 4. Kembali ke root dan jalankan!
cd /var/www/euginebill
echo "🚀 Berangkat! Jalankan container..."
docker compose -f docker-compose-sstp.yml up -d

echo ""
echo "================================================================="
echo "✅ SSTP BERHASIL DI-SETUP PADA PORT 444"
echo "================================================================="
echo "👉 File Sertifikat CA ada di: vpn/sstp/certs/ca.crt"
echo "👉 Ambil file 'ca.crt' tersebut untuk di-Import ke Mikrotik!"
echo "================================================================="
