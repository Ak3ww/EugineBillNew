#!/bin/bash
# =================================================================
# 🚨 EUGINEBILL VPN EMERGENCY KILLSWITCH (Tombol Bom)
# Perintah ini akan melenyapkan container VPN secepat kilat.
# =================================================================

echo "🚨 MENGEKSEKUSI PENGHENTIAN DARURAT VPN..."

# 1. Hentikan container
docker stop euginebill-sstp 2>/dev/null
docker stop euginebill-vpn 2>/dev/null

# 2. Hapus container
docker rm euginebill-sstp 2>/dev/null
docker rm euginebill-vpn 2>/dev/null

echo "✅ VPN TELAH DIMATIKAN TOTAL."
echo "👉 Jaringan Mikrotik Tegal/Puri otomatis akan kembali normal."
echo "👉 Refresh halaman Dashboard EugineBill Anda sekarang."
