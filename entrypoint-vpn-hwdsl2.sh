#!/bin/bash
set -e

echo "🚀 Starting EugineBill pristine hwdsl2 VPN..."

# 1. NAT Masquerade (Run once in background so it applies after network interfaces are up)
(
    sleep 5
    iptables -t nat -C POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE
    iptables -t nat -C POSTROUTING -s 192.168.42.0/24 -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 192.168.42.0/24 -j MASQUERADE
    iptables -C FORWARD -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I FORWARD -p tcp --dport 8728:8729 -j ACCEPT
    echo 1 > /sys/net/ipv4/ip_forward || true

    # Provide our custom, heavily-logged L2TP options after hwdsl2 run.sh generates its default
    cat << 'EORF' > /etc/ppp/options.xl2tpd
require-mschap-v2
ipcp-accept-local
ipcp-accept-remote
ms-dns 8.8.8.8
ms-dns 8.8.4.4
idle 1800
mtu 1400
mru 1400
nodefaultroute
debug
proxyarp
auth
name l2tpd
logfile /dev/stdout
EORF

) &

# 2. Preparation for Direct File Auth
mkdir -p /etc/ppp
touch /etc/ppp/chap-secrets
chmod 600 /etc/ppp/chap-secrets

# 3. Environment Handover
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
