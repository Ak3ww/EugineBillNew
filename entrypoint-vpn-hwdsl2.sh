#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill Smart-Wrapper VPN Server (v24.47)..."

# 1. SMART PPPD WRAPPER (Power-Hijack Protocol Negotiation)
if [ ! -f /usr/sbin/pppd.real ]; then
    echo "🛠️ [DEBUG] Memasang Jaket Pintar (Smart PPPD Wrapper)..."
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
# Hijack: Ganti argumen MD5-CHAP menjadi MSCHAP-v2 saat runtime
ARGS=$(echo "$@" | sed 's/require-chap/require-mschap-v2 refuse-chap/g')
echo "[$STAMP] [PPPD DEBUG] Hijack Arguments: $ARGS" >> /var/log/pppd-debug.log
/usr/sbin/pppd.real $ARGS >> /var/log/pppd-debug.log 2>&1
EOW
    chmod +x /usr/sbin/pppd
    touch /var/log/pppd-debug.log
fi

# 2. Background Monitor & Log Streamer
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
            # Sync to actual ppp location
            cp -f /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
            chmod 600 /etc/ppp/chap-secrets
            
            # INSPEKTOR: Tampilkan isi buku absen di log untuk verifikasi
            echo "------------------------------------------------"
            echo "📖 [INSPEKTUR] Isi Buku Absen (chap-secrets):"
            cat /etc/ppp/chap-secrets
            echo "------------------------------------------------"
        fi
        
        # Additional Sanitization (Prevent 'using' error)
        if [ -f /etc/ppp/options.xl2tpd ]; then
            sed -i '/[Uu]sing/d' /etc/ppp/options.xl2tpd
            sed -i '/[Xx]l2tpd/d' /etc/ppp/options.xl2tpd
        fi
        sleep 10
    done
) &

# 3. Handover to original hwdsl2 entrypoint
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
