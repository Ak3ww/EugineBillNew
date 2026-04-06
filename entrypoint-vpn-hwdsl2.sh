#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 VPN (Back to Basics Mode)..."

# 1. Background Guard (INTEL GERILYA)
# Hanya memastikan jalur data dari Dashboard ke pelanggan VPN terbuka
(
    while true; do
        # NAT Masquerade agar Dashboard bisa menyapa IP Pelanggan VPN
        iptables -t nat -C POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE
        iptables -t nat -C POSTROUTING -s 192.168.42.0/24 -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 192.168.42.0/24 -j MASQUERADE
        
        # Izinkan Jalur API Keamanan
        iptables -C FORWARD -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I FORWARD -p tcp --dport 8728:8729 -j ACCEPT
        
        # Aktifkan Forwarding di Kernel
        echo 1 > /proc/sys/net/ipv4/ip_forward
        
        sleep 15
    done
) &

# 2. Preparation for Direct File Auth
# Mesin hwdsl2 akan otomatis membaca /etc/ppp/chap-secrets
mkdir -p /etc/ppp
touch /etc/ppp/chap-secrets
chmod 600 /etc/ppp/chap-secrets

# 3. Environment Handover
# Menggunakan setingan bawaan hwdsl2 yang paling stabil
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

# Jalankan mesin asli tanpa intervensi pppd wrapper lagi
exec /opt/src/run.sh
