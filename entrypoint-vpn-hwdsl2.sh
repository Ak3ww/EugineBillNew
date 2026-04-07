#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill Smart-Sentinel VPN Server (v24.52)..."

# 1. SMART PPPD WRAPPER & HIJACKER (Power-Hijack Status Detection)
if [ ! -f /usr/sbin/pppd.real ]; then
    echo "🛠️ [DEBUG] Memasang Jaket Pintar (Smart PPPD Hijacker)..."
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
# Capture Arguments
ARGS=$(echo "$@" | sed 's/require-chap/require-mschap-v2 refuse-chap/g')

# 1. Log to Internal Debug (for docker logs)
echo "[$STAMP] [PPPD DEBUG] Hijack Arguments: $ARGS" >> /var/log/pppd-debug.log

# 2. Run pppd and capture output to detect CONNECT event
# We run pppd in foreground (nodetach is usually in ARGS) and stream his thoughts
/usr/sbin/pppd.real $ARGS 2>&1 | tee -a /var/log/pppd-debug.log | while read line; do
    # Look for: "local  IP address 192.168.42.1" and "remote IP address 192.168.42.10"
    if echo "$line" | grep -q "remote IP address"; then
        IP=$(echo "$line" | awk '{print $NF}')
        # Infer username from ARGS (pppd doesn't always repeat it clearly in stdout logs)
        USER_ID=$(echo "$ARGS" | grep -o 'node_[0-9]*' | head -1)
        echo "[$STAMP] CONNECT $USER_ID $IP" >> /etc/ppp/custom/vpn-status.log
    fi
    # Look for: "Connection terminated."
    if echo "$line" | grep -q "Connection terminated"; then
        USER_ID=$(echo "$ARGS" | grep -o 'node_[0-9]*' | head -1)
        echo "[$STAMP] DISCONNECT $USER_ID" >> /etc/ppp/custom/vpn-status.log
    fi
done
EOW
    chmod +x /usr/sbin/pppd
    touch /var/log/pppd-debug.log
    touch /etc/ppp/custom/vpn-status.log
    chmod 666 /etc/ppp/custom/vpn-status.log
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
            sed -i '/[Uu]using/d' /etc/ppp/options.xl2tpd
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
