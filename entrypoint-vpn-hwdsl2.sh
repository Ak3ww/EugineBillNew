#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 VPN (Universal PAP & Mikrotik Friendly Mode)..."

# 1. Background Guard (INTEL GERILYA)
(
    while true; do
        # NAT Masquerade agar Dashboard bisa menyapa IP Pelanggan VPN
        iptables -t nat -C POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE
        iptables -t nat -C POSTROUTING -s 192.168.42.0/24 -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 192.168.42.0/24 -j MASQUERADE
        iptables -C FORWARD -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I FORWARD -p tcp --dport 8728:8729 -j ACCEPT
        echo 1 > /proc/sys/net/ipv4/ip_forward

        # 2. OVERRIDE OPTIONS (Every 10 seconds to fight internal container rewrites)
        # Kami paksa mschap-v2 MATI dan PAP HIDUP
        cat << 'EORF' > /etc/ppp/options.xl2tpd
# Allow PAP and friends
require-pap
require-mschap-v2
ipcp-accept-local
ipcp-accept-remote
# Networking basics
ms-dns 8.8.8.8
ms-dns 8.8.4.4
idle 1800
mtu 1400
mru 1400
nodefaultroute
debug
lock
proxyarp
noauth
EORF
        
        sleep 10
    done
) &

# 3. Preparation for Direct File Auth
mkdir -p /etc/ppp
touch /etc/ppp/chap-secrets
chmod 600 /etc/ppp/chap-secrets

# 4. PPPD HEALER v3: Hapus semua penghalang PAP dari argumen command-line
mv /usr/sbin/pppd /usr/sbin/pppd.real || true
cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# Hilangkan semua larangan PAP dan paksaan auth
ARGS=$(echo "$@" | sed 's/refuse-pap//g' | sed 's/refuse-chap//g' | sed 's/refuse-mschap//g' | sed 's/require-chap//g' | sed 's/auth //g' | sed 's/+mschap-v2//g')
# Masukkan file opsi kita yang ramah
NEW_ARGS="file /etc/ppp/options.xl2tpd noauth require-pap $ARGS"
/usr/sbin/pppd.real $NEW_ARGS
EOW
chmod +x /usr/sbin/pppd

# 5. Environment Handover
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
