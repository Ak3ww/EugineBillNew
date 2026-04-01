#!/bin/bash
# =================================================================
# 🚨 EUGINEBILL EMERGENCY TERMINATOR (L2TP & WIREGUARD)
# =================================================================

echo "🚨 MEMULAI PROTOKOL DARURAT: MEMATIKAN VPN..."

# 1. Hentikan seluruh container VPN
docker stop euginebill-vpn 2>/dev/null
docker rm euginebill-vpn 2>/dev/null

# 2. Reset IP Forwarding (Opsional, lebih aman agar tidak ada routing bocor)
# sysctl -w net.ipv4.ip_forward=0

echo "✅ SELURUH JALUR VPN TELAH DIPUTUS INSTAN."
echo "👉 Akses Mikrotik via Publik tetap menyala jika Anda tidak memutus Port API."
echo "👉 Pantau log Mikrotik via Winbox jika ada Loopback."
