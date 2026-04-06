#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill MSCHAPv2-Aligned VPN Server (v24.45)..."

# 1. PPPD Wrapper (Intercept for absolute logging visibility)
if [ ! -f /usr/sbin/pppd.real ]; then
    echo "🛠️ [DEBUG] Memasang Jaket Log (PPPD Wrapper)..."
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
echo "[$STAMP] [PPPD DEBUG] Dipanggil dengan: $@" >> /var/log/pppd-debug.log
/usr/sbin/pppd.real "$@" >> /var/log/pppd-debug.log 2>&1
EOW
    chmod +x /usr/sbin/pppd
    touch /var/log/pppd-debug.log
fi

# 2. Background Monitor & Protocol Tuner & Log Streamer
(
    echo "🛠️ [DEBUG] Menunggu sistem L2TP init (8 detik)..."
    sleep 8
    
    # Forwarding fix
    echo 1 > /proc/sys/net/ipv4/ip_forward || true
    
    # Log streaming (Tail debug log to stdout so it shows in docker logs)
    tail -f /var/log/pppd-debug.log &

    # Protocol & Secrets Sync loop
    while true; do
        if [ -f /etc/ppp/custom/chap-secrets ]; then
            cp -f /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
            chmod 600 /etc/ppp/chap-secrets
        fi
        
        # Protocol Tuning (Force MSCHAPv2 for Mikrotik)
        if [ -f /etc/ppp/options.xl2tpd ]; then
            # Clean up older 'using' errors first
            sed -i '/[Uu]sing/d' /etc/ppp/options.xl2tpd
            sed -i '/[Xx]l2tpd/d' /etc/ppp/options.xl2tpd
            
            # Injection of MSCHAPv2 preferred options
            # We explicitly refuse MD5-CHAP and Pap, and require MS-CHAP-v2
            if ! grep -q "require-mschap-v2" /etc/ppp/options.xl2tpd; then
                echo "debug" >> /etc/ppp/options.xl2tpd
                echo "dump" >> /etc/ppp/options.xl2tpd
                echo "refuse-pap" >> /etc/ppp/options.xl2tpd
                echo "refuse-chap" >> /etc/ppp/options.xl2tpd
                echo "require-mschap-v2" >> /etc/ppp/options.xl2tpd
                echo "proxyarp" >> /etc/ppp/options.xl2tpd
                echo "🛠️ [SUCCESS] Protocol MSCHAPv2 disuntikkan ke options.xl2tpd."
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
