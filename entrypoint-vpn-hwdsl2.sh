#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill Bulletproof-Sentinel VPN Server (v24.57)..."

# 1. PRE-CONFIGURATION (Standard L2TP/IPsec)
mkdir -p /etc/ppp/ip-up.d
mkdir -p /etc/ppp/ip-down.d

# 2. BULLETPROOF SENTINEL: Hook via ip-up.d (Safety first!)
# We create a script IN the ip-up.d directory instead of overwriting the main binary
cat << 'EOM' > /etc/ppp/ip-up.d/99euginebill
#!/bin/sh
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
# $1=interface $4=local_ip $5=remote_ip $6=ipparam
REMOTE_IP=$5
USER_PARAM=$6
[ -z "$USER_PARAM" ] && USER_PARAM="unknown"
echo "[$STAMP] CONNECT $USER_PARAM $REMOTE_IP ($1)" >> /etc/ppp/custom/vpn-status.log
EOM
chmod +x /etc/ppp/ip-up.d/99euginebill

cat << 'EOM' > /etc/ppp/ip-down.d/99euginebill
#!/bin/sh
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
USER_PARAM=$6
[ -z "$USER_PARAM" ] && USER_PARAM="unknown"
echo "[$STAMP] DISCONNECT $USER_PARAM" >> /etc/ppp/custom/vpn-status.log
EOM
chmod +x /etc/ppp/ip-down.d/99euginebill

# 3. SMART PPPD WRAPPER (Robust Argument Injection)
if [ ! -f /usr/sbin/pppd.real ]; then
    echo "🛠️ [DEBUG] Memasang Jaket Anti-Peluru (Bulletproof PPPD Hijacker)..."
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# 1. Force Protocols
NEW_ARGS=$(echo "$@" | sed 's/require-chap/require-mschap-v2 refuse-chap/g')
# 2. Inject ipparam if node identity exists in arguments
USERNAME=$(echo "$@" | grep -o 'node_[0-9]*' | head -1)
if [ ! -z "$USERNAME" ]; then
    NEW_ARGS="$NEW_ARGS ipparam $USERNAME"
fi
# 3. EXEC Original with NEW ARGS
exec /usr/sbin/pppd.real $NEW_ARGS
EOW
    chmod +x /usr/sbin/pppd
    touch /etc/ppp/custom/vpn-status.log
    chmod 666 /etc/ppp/custom/vpn-status.log
fi

# 4. Background Monitor & Log Streamer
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

# 5. Handover to original hwdsl2 entrypoint
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
