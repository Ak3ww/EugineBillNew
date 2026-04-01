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
mkdir -p vpn/l2tp vpn/wireguard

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
