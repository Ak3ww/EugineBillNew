#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 IPsec/L2TP Gateway (Healed PAP Mode)..."

# 1. Background Guard (INTEL GERILYA)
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

# 3. CONFIGURE OPTIONS: SEED FOR PPPD
rm -f /etc/ppp/options.xl2tpd
cat << 'EOR' > /etc/ppp/options.xl2tpd
ipcp-accept-local
ipcp-accept-remote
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

# 4. DEBUG WRAPPER & HEALER (PENTING!)
# Menyaring dan menghapus bisikan 'refuse-pap' dan 'require-chap' dari mesin hwdsl2
mv /usr/sbin/pppd /usr/sbin/pppd.real || true
cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# HAPUS bisikan jahat yang menolak PAP
ARGS=$(echo "$@" | sed 's/refuse-pap//g' | sed 's/require-chap//g' | sed 's/require-mschap-v2//g' | sed 's/auth//g')
# TAMBAHKAN perintah wajib PAP
NEW_ARGS="require-pap $ARGS"

echo "[HEALED] PPPD DIPANGGIL ASLI: $@" >> /var/log/debug-pppd.log
echo "[HEALED] PPPD DIPANGGIL MODIFIKASI: $NEW_ARGS" >> /var/log/debug-pppd.log
/usr/sbin/pppd.real $NEW_ARGS >> /var/log/debug-pppd.log 2>&1
EOW
chmod +x /usr/sbin/pppd

# 5. Hand over control to hwdsl2 run.sh
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
