#!/bin/bash
set -e

echo "🚀 Starting EugineBill pristine hwdsl2 VPN..."

# 1. NAT Masquerade (Run once in background so it applies after network interfaces are up)
(
    sleep 5
    iptables -t nat -C POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE
    iptables -t nat -C POSTROUTING -s 192.168.42.0/24 -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 192.168.42.0/24 -j MASQUERADE
    iptables -C FORWARD -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I FORWARD -p tcp --dport 8728:8729 -j ACCEPT
    echo 1 > /proc/sys/net/ipv4/ip_forward || true

    # Sync chap-secrets gracefully without touching other /etc/ppp core files
    while true; do
        if [ -f /etc/ppp/custom/chap-secrets ]; then
            cat /etc/ppp/custom/chap-secrets > /etc/ppp/chap-secrets
        fi
        sleep 5
    done
) &

# 1B. Log Injection & Sanitization (Ensure no 'Using' trash exists in options)
(
    sleep 8
    if [ -f /etc/ppp/options.xl2tpd ]; then
        # Remove any accidental log lines that might have entered the file
        sed -i '/[Uu]sing/d' /etc/ppp/options.xl2tpd
        sed -i '/xl2tpd/d' /etc/ppp/options.xl2tpd
        # Add clean debug options
        echo "debug" >> /etc/ppp/options.xl2tpd
    fi
) &

# 2. Environment Handover
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
