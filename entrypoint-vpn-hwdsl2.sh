#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill Hybrid-Debug VPN Server (v24.43)..."

# 1. PPPD Wrapper (Intercept for absolute logging visibility)
# Only run this once at boot
if [ ! -f /usr/sbin/pppd.real ]; then
    echo "🛠️ [DEBUG] Memasang Jaket Log (PPPD Wrapper)..."
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# Log arguments and output to a dedicated file
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
echo "[$STAMP] [PPPD DEBUG] Dipanggil dengan: $@" >> /var/log/pppd-debug.log
/usr/sbin/pppd.real "$@" >> /var/log/pppd-debug.log 2>&1
EOW
    chmod +x /usr/sbin/pppd
    touch /var/log/pppd-debug.log
fi

# 2. Background Monitor & Sanitizer & Log Streamer
(
    echo "🛠️ [DEBUG] Menunggu sistem L2TP init (8 detik)..."
    sleep 8
    
    # Forwarding fix
    echo 1 > /proc/sys/net/ipv4/ip_forward || true
    
    # Log streaming (Tail debug log to stdout so it shows in docker logs)
    tail -f /var/log/pppd-debug.log &

    # Perpetual Sync loop
    while true; do
        if [ -f /etc/ppp/custom/chap-secrets ]; then
            cp -f /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
            chmod 600 /etc/ppp/chap-secrets
        fi
        
        # Sanitization (Prevent 'using' error)
        if [ -f /etc/ppp/options.xl2tpd ]; then
            sed -i '/[Uu]sing/d' /etc/ppp/options.xl2tpd
            sed -i '/[Xx]l2tpd/d' /etc/ppp/options.xl2tpd
            if ! grep -q "debug" /etc/ppp/options.xl2tpd; then
                echo "debug" >> /etc/ppp/options.xl2tpd
                echo "dump" >> /etc/ppp/options.xl2tpd
            fi
        fi
        sleep 10
    done
) &

# 3. Handover to original hwdsl2 entrypoint
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
