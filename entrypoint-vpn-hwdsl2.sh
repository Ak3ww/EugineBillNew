#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill Bulletproof-Sentinel VPN Server (v24.56)..."

# 1. PRE-CONFIGURATION (Standard L2TP/IPsec)
mkdir -p /etc/ppp/ip-up.d
mkdir -p /etc/ppp/ip-down.d

# 2. BULLETPROOF SENTINEL: IP-UP HOOK (Direct Event Detection)
cat << 'EOM' > /etc/ppp/ip-up
#!/bin/sh
# $1=interface $4=local_ip $5=remote_ip $6=ipparam
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
IFACE=$1
REMOTE_IP=$5
USER_PARAM=$6

# Detect the node username from ipparam or log
[ -z "$USER_PARAM" ] && USER_PARAM="unknown"

echo "[$STAMP] CONNECT $USER_PARAM $REMOTE_IP ($IFACE)" >> /etc/ppp/custom/vpn-status.log
EOM
chmod +x /etc/ppp/ip-up

# 3. BULLETPROOF SENTINEL: IP-DOWN HOOK
cat << 'EOM' > /etc/ppp/ip-down
#!/bin/sh
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
USER_PARAM=$6
[ -z "$USER_PARAM" ] && USER_PARAM="unknown"

echo "[$STAMP] DISCONNECT $USER_PARAM" >> /etc/ppp/custom/vpn-status.log
EOM
chmod +x /etc/ppp/ip-down

# 4. SMART PPPD WRAPPER (Power-Hijack & IPPARAM injection)
if [ ! -f /usr/sbin/pppd.real ]; then
    echo "🛠️ [DEBUG] Memasang Jaket Anti-Peluru (Bulletproof PPPD Hijacker)..."
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# Capture Arguments and inject ipparam for tracking
USERNAME=$(echo "$@" | grep -o 'node_[0-9]*' | head -1)
ARGS=$(echo "$@" | sed "s/require-chap/require-mschap-v2 refuse-chap ipparam $USERNAME/g")

# Run pppd. The ip-up/ip-down hooks will handle the logging!
exec /usr/sbin/pppd.real $ARGS
EOW
    chmod +x /usr/sbin/pppd
    touch /etc/ppp/custom/vpn-status.log
    chmod 666 /etc/ppp/custom/vpn-status.log
fi

# 5. Background Monitor & Log Streamer
(
    echo "🛠️ [DEBUG] Menunggu sistem L2TP init (8 detik)..."
    sleep 8
    
    # Forwarding fix
    echo 1 > /proc/sys/net/ipv4/ip_forward || true
    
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
        
        # Additional Sanitization
        if [ -f /etc/ppp/options.xl2tpd ]; then
            sed -i '/[Uu]using/d' /etc/ppp/options.xl2tpd
            sed -i '/[Xx]l2tpd/d' /etc/ppp/options.xl2tpd
        fi
        sleep 10
    done
) &

# 6. Handover to original hwdsl2 entrypoint
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
