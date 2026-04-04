#!/bin/bash
set -e

# =================================================================
# 🛡️ EUGINEBILL VPN PRO (L2TP & AUTO-WIREGUARD v2.0)
# =================================================================

# 1. IP Forwarding
sysctl -w net.ipv4.ip_forward=1

# 2. WireGuard Key Generator (Anti-Ribet)
mkdir -p /etc/wireguard
if [ ! -f /etc/wireguard/private.key ]; then
    echo "🔑 Generating WireGuard Server Keys..."
    wg genkey | tee /etc/wireguard/private.key | wg pubkey > /etc/wireguard/public.key
fi

# Generate wg0.conf kalau kosong
if [ ! -s /etc/wireguard/wg0.conf ]; then
    PRIV_KEY=$(cat /etc/wireguard/private.key)
    cat > /etc/wireguard/wg0.conf <<EOW
[Interface]
PrivateKey = $PRIV_KEY
Address = 10.8.0.1/24
ListenPort = 51820
PostUp = iptables -A FORWARD -i wg0 -j ACCEPT; iptables -t nat -A POSTROUTING -o eth0 -j MASQUERADE
PostDown = iptables -D FORWARD -i wg0 -j ACCEPT; iptables -t nat -D POSTROUTING -o eth0 -j MASQUERADE
EOW
fi

# 3. NAT & Routing
EXT_IF=$(ip route | grep default | awk '{print $5}' | head -n1)
iptables -t nat -A POSTROUTING -o $EXT_IF -j MASQUERADE
# 📡 RADIUS BRIDGE (Mikrotik -> Radius Container)

iptables -t nat -A PREROUTING -d 192.168.100.1 -p udp --dport 1812 -j DNAT --to-destination radius:1812

iptables -t nat -A PREROUTING -d 192.168.100.1 -p udp --dport 1813 -j DNAT --to-destination radius:1813

# 📡 WIREGUARD BRIDGE (Untuk ROS 7)

iptables -t nat -A PREROUTING -d 10.8.0.1 -p udp --dport 1812 -j DNAT --to-destination radius:1812

iptables -t nat -A PREROUTING -d 10.8.0.1 -p udp --dport 1813 -j DNAT --to-destination radius:1813

# 4. Generate accel-ppp (L2TP)
RADIUS_IP="radius" # Pake nama kontainer biar dinamis kawan!
cat > /etc/accel-ppp.conf <<EOC
[modules]
log_file
l2tp
auth_mschap_v2
ippool
radius

[log]
log-file=/var/log/accel-ppp/accel-ppp.log
level=3

[l2tp]
bind=0.0.0.0
port=1701

[ippool]
gw-ip-address=192.168.100.1
range=192.168.100.2-254

[radius]
server=$RADIUS_IP,testing123,1812,1813
verbose=1
timeout=5
EOC

# 5. Jalankan Service
echo "🚀 Starting WireGuard..."
wg-quick up wg0 || true

echo "🚀 Starting L2TP Server..."
exec /usr/sbin/accel-pppd -c /etc/accel-ppp.conf
