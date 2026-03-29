#!/bin/bash
# =================================================================
# 🛡️ EUGINEBILL VPN AUTO-PROVISIONING ENGINE (SSTP & WIREGUARD)
# =================================================================

# 1. Bersihkan sisa-sisa lama
echo "🧹 Membersihkan sisa instalasi lama..."
docker stop euginebill-vpn 2>/dev/null
docker rm euginebill-vpn 2>/dev/null

# 2. Siapkan Folder
echo "📁 Menyiapkan folder konfigurasi..."
mkdir -p vpn/sstp/certs vpn/wireguard

# 3. Generate Certificate (.pem) - SSTP
if [ ! -f vpn/sstp/certs/server.pem ]; then
    echo "🔑 Membuat Sertifikat SSL (SSTP)..."
    cd vpn/sstp/certs
    openssl genrsa -out ca.key 2048
    openssl req -new -x509 -days 3650 -key ca.key -out ca.crt -subj "/CN=EugineBill-CA"
    openssl genrsa -out server.key 2048
    openssl req -new -key server.key -out server.csr -subj "/CN=euginebill"
    openssl x509 -req -days 3650 -in server.csr -CA ca.crt -CAkey ca.key -set_serial 01 -out server.crt
    cat server.crt server.key > server.pem
    cd ../../../
fi

# 4. Inisialisasi WireGuard (WG)
if [ ! -f vpn/wireguard/wg0.conf ]; then
    echo "🛡️ Inisialisasi WireGuard Host..."
    # Kita akan biarkan Laravel yang menanam config WG nanti
    touch vpn/wireguard/wg0.conf
fi

# 5. Build & Run
echo "🚀 Membangun Engine VPN Lokal (SSTP & WG)..."
docker compose -f docker-compose-vpn.yml build
docker compose -f docker-compose-vpn.yml up -d

echo ""
echo "================================================================="
echo "✅ VPN ENGINE AKTIF (PORT 444 & 51820)"
echo "================================================================="
echo "👉 Gunakan jalur 192.168.100.1 untuk Gateway RADIUS."
echo "👉 Status: RUNNING (Zero-Touch Ready)"
echo "================================================================="
