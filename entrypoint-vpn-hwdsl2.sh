#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 IPsec/L2TP Gateway (Direct Database Sync Mode)..."

# 1. Background Guard (INTEL GERILYA)
# Memastikan IP Forwarding dan NAT aktif untuk pelanggan VPN
(
    while true; do
        # [NEW] NAT Masquerade for Gateway Routing (allow app -> vpn clients)
        iptables -t nat -C POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE
        iptables -t nat -C POSTROUTING -s 192.168.42.0/24 -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 192.168.42.0/24 -j MASQUERADE

        # [NEW] Allow Management API (Mikrotik TCP 8728, 8729) to reach VPN Clients
        iptables -C FORWARD -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I FORWARD -p tcp --dport 8728:8729 -j ACCEPT
        iptables -C OUTPUT -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I OUTPUT -p tcp --dport 8728:8729 -j ACCEPT
        
        # Ensure IP Forwarding is active in kernel
        echo 1 > /proc/sys/net/ipv4/ip_forward
        
        sleep 10
    done
) &

# 2. Preparation for Direct File Auth
# Memastikan file chap-secrets ada dan bisa dibaca
mkdir -p /etc/ppp
touch /etc/ppp/chap-secrets
chmod 600 /etc/ppp/chap-secrets

# 3. Clean up any stale RADIUS configs (Just in case)
rm -f /etc/ppp/options.xl2tpd
cat << 'EOR' > /etc/ppp/options.xl2tpd
require-mschap-v2
refuse-chap
refuse-mschap
refuse-pap
ipcp-accept-local
ipcp-accept-remote
ms-dns 8.8.8.8
ms-dns 8.8.4.4
idle 1800
mtu 1400
mru 1400
nodefaultroute
debug
lock
proxyarp
auth
EOR

# 4. Hand over control to original hwdsl2 script but forced to ignore radius
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
