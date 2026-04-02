#!/bin/bash
set -e

# =================================================================
# 🛡️ EUGINEBILL VPN ORCHESTRATOR (L2TP & WIREGUARD)
# =================================================================

# 1. Aktifkan IP Forwarding
echo "🌐 Enabling IP Forwarding..."
sysctl -w net.ipv4.ip_forward=1

# 2. Persiapan Folder
mkdir -p /var/log/accel-ppp /etc/ppp /var/lib/accel-ppp

# 3. 🔥 EMERGENCY FIX: NAT MASQUERADE (Internet Pelanggan)
echo "🔥 Setting up NAT Masquerade..."
# Ambil interface utama (biasanya eth0 di docker)
EXT_IF=$(ip route | grep default | awk '{print $5}' | head -n1)
# Gunakan subnet /24 untuk rule NAT (Lebih aman dari range IP)
VPN_SUBNET=$(echo ${LOCAL_IP:-192.168.100.1} | cut -d. -f1-3).0/24
iptables -t nat -A POSTROUTING -s $VPN_SUBNET -o $EXT_IF -j MASQUERADE
iptables -A FORWARD -i $EXT_IF -m state --state RELATED,ESTABLISHED -j ACCEPT
iptables -A FORWARD -s $VPN_SUBNET -j ACCEPT

# 📡 RADIUS BRIDGE (Forward Mikrotik -> Radius Container)
# Mikrotik (192.168.100.x) -> VPS Tunnel Gateway (192.168.100.1:1812) -> Radius Container (172.20.0.7:1812)
echo "📡 Enabling RADIUS Port Forwarding..."
iptables -t nat -A PREROUTING -p udp --dport 1812 -j DNAT --to-destination 172.20.0.7:1812
iptables -t nat -A PREROUTING -p udp --dport 1813 -j DNAT --to-destination 172.20.0.7:1813

# SNAT: Agar Radius melihat paket datang dari IP kontainer VPN (172.20.0.8) 
# Ini mengatasi masalah routing balik dari Radius -> Mikrotik
iptables -t nat -A POSTROUTING -d 172.20.0.7 -p udp -j MASQUERADE

# ⚡ CoA BRIDGE (Radius/App -> Mikrotik CoA 3799)
# Jika App/Radius menembak CoA ke tunnel IP Mikrotik, pastikan diizinkan lewat
iptables -A FORWARD -d $VPN_SUBNET -p udp --dport 3799 -j ACCEPT

# 4. Generate Konfigurasi accel-ppp (Murni L2TP)
cat > /etc/accel-ppp.conf <<EOF
[modules]
log_file
iprange
l2tp
auth_mschap_v2
ippool
chap-secrets
radius

[log]
log-file=/var/log/accel-ppp/accel-ppp.log
log-emerg=/var/log/accel-ppp/accel-ppp.log
log-fail-file=/var/log/accel-ppp/accel-ppp.log
level=3

[l2tp]
bind=0.0.0.0
port=1701
verbose=1

[ppp]
verbose=1
min-mtu=1280
mtu=1400
mru=1400
require-mschap-v2=1

[auth]
any-login=0
noauth=0

[ippool]
gw-ip-address=${LOCAL_IP:-192.168.100.1}
range=${REMOTE_IP_RANGE:-192.168.100.2-100}

[chap-secrets]
gw-ip-address=${LOCAL_IP:-192.168.100.1}

[client-ip-range]
0.0.0.0/0
127.0.0.1

[iprange]
0.0.0.0/0
127.0.0.1

[radius]
server=172.20.0.7,testing123,1812,1813
dae-server=0.0.0.0:1700,testing123
verbose=1
timeout=5
max-try=3
EOF

# 5. Tambahkan User ke chap-secrets (Legacy/Direct)
if [ ! -z "$USERNAME" ] && [ ! -z "$PASSWORD" ]; then
    echo "\"$USERNAME\" * \"$PASSWORD\" *" > /etc/ppp/chap-secrets
fi

# 6. Jalankan WireGuard (opsional)
if [ -f /etc/wireguard/wg0.conf ]; then
    echo "🚀 Starting WireGuard..."
    wg-quick up wg0 || true
fi

# 7. Jalankan L2TP Server (Foreground)
echo "🚀 Starting L2TP Server (accel-pppd)..."
exec /usr/sbin/accel-pppd -c /etc/accel-ppp.conf
