#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 IPsec/L2TP Gateway (Universal PAP Mode)..."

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
mkdir -p /etc/ppp
touch /etc/ppp/chap-secrets
chmod 600 /etc/ppp/chap-secrets

# 3. CONFIGURE OPTIONS: UNIVERSAL PAP MODE (Sesuai UI Dashboard)
rm -f /etc/ppp/options.xl2tpd
cat << 'EOR' > /etc/ppp/options.xl2tpd
# Allow PAP - Refuse others
require-pap
refuse-chap
refuse-mschap
refuse-mschap-v2

# IP Assignment Flexibility
ipcp-accept-local
ipcp-accept-remote

# Networking
ms-dns 8.8.8.8
ms-dns 8.8.4.4
idle 1800
mtu 1280
mru 1280
nodefaultroute
debug
lock
proxyarp
auth
EOR

# 4. DEBUG WRAPPER: Pastikan Log Terlahir!
mv /usr/sbin/pppd /usr/sbin/pppd.real || true
cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
echo "[UNIVERSAL] PPPD DIPANGGIL: $@" >> /var/log/debug-pppd.log
/usr/sbin/pppd.real "$@" >> /var/log/debug-pppd.log 2>&1
EOW
chmod +x /usr/sbin/pppd

# 5. Hand over control to hwdsl2 run.sh
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
