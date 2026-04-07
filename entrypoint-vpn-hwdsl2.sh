#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill Bulletproof-Sentinel VPN Server (v24.66)..."

# 1. PRE-CONFIGURATION
mkdir -p /etc/ppp/custom
touch /etc/ppp/custom/vpn-status.log
chmod 666 /etc/ppp/custom/vpn-status.log

# 2. SMART PPPD WRAPPER (Robust Argument Injection)
if [ ! -f /usr/sbin/pppd.real ]; then
    echo "🛠️ [DEBUG] Memasang Jaket Anti-Peluru (Bulletproof PPPD Hijacker)..."
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# 1. Force Protocols
NEW_ARGS=$(echo "$@" | sed 's/require-chap/require-mschap-v2 refuse-chap/g')
# 2. Inject ipparam if node identity exists
USERNAME=$(echo "$@" | grep -o 'node_[0-9]*' | head -1)
if [ ! -z "$USERNAME" ]; then
    NEW_ARGS="ipparam $USERNAME $NEW_ARGS"
fi
# 3. EXEC Original
exec /usr/sbin/pppd.real $NEW_ARGS
EOW
    chmod +x /usr/sbin/pppd
fi

# 3. ATOMIC SYNC (v24.76)
# We link the custom secrets to the system path.
if [ -f /etc/ppp/custom/chap-secrets ]; then
    echo "🛠️ [DEBUG] Mengaktifkan Jembatan Buku Tamu (Atomic Link)..."
    ln -sf /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
fi

# BACKGROUND WATCHDOG (Failsafe)
(
    while true; do
        if [ ! -L /etc/ppp/chap-secrets ] && [ -f /etc/ppp/custom/chap-secrets ]; then
            ln -sf /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
        fi
        sleep 10
    done
) &

# 4. BACKGROUND SENTINEL INJECTOR (Delayed for safety)
(
    echo "🛠️ [DEBUG] Sentinel mata-mata akan aktif dalam 15 detik..."
    sleep 15
    
    # FORWARDING FIX
    echo 1 > /proc/sys/net/ipv4/ip_forward || true
    
    # INJECT LOGGING INTO EXISTING HOOKS (Pulse Sentinel v24.73)
    if [ -f /etc/ppp/ip-up ]; then
        echo "🛡️ [SENTINEL] Menyisipkan mata-mata PULSE ke ip-up..."
        sed -i '2i STAMP=$(date "+%Y-%m-%d %H:%M:%S")\necho "[$STAMP] CONNECT $6 $5 ($1)" >> /etc/ppp/custom/vpn-status.log\ntouch "/etc/ppp/custom/$6.pulse"' /etc/ppp/ip-up
    fi
    if [ -f /etc/ppp/ip-down ]; then
        echo "🛡️ [SENTINEL] Menyisipkan mata-mata PULSE ke ip-down..."
        sed -i '2i STAMP=$(date "+%Y-%m-%d %H:%M:%S")\necho "[$STAMP] DISCONNECT $6" >> /etc/ppp/custom/vpn-status.log\nrm -f "/etc/ppp/custom/$6.pulse"' /etc/ppp/ip-down
    fi
) &

# 5. Handover to original hwdsl2 entrypoint
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
