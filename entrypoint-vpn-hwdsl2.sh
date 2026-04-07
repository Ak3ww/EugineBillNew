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

# 3. ATOMIC SYNC WATCHDOG (v24.82)
# We ensure the bridge is ALWAYS active, even if the source file arrives late.
(
    while true; do
        if [ -f /etc/ppp/custom/chap-secrets ]; then
            # Re-link every 5 seconds to ensure absolute synchronization
            ln -sf /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
        fi
        sleep 5
    done
) &

# 4. SENTINEL INJECTOR (v24.77 - INSTANT PULSE)
echo "🛡️ [SENTINEL] Mengaktifkan Mata-Mata Pulsa Secara Instan..."

# FORWARDING FIX
echo 1 > /proc/sys/net/ipv4/ip_forward || true

# INJECT LOGGING INTO EXISTING HOOKS (Pulse Sentinel v24.86 - IDENTITY_SAFE)
if [ -f /etc/ppp/ip-up ]; then
    echo "🛡️ [SENTINEL] Menyisipkan mata-mata PULSE ke ip-up..."
    # We use $PEERNAME because $6 (ipparam) can be empty. $PEERNAME is always the login username.
    sed -i '2i STAMP=$(date "+%Y-%m-%d %H:%M:%S")\necho "[$STAMP] CONNECT $PEERNAME $5 ($1)" >> /etc/ppp/custom/vpn-status.log\ntouch "/etc/ppp/custom/$PEERNAME.pulse"' /etc/ppp/ip-up
fi
if [ -f /etc/ppp/ip-down ]; then
    echo "🛡️ [SENTINEL] Menyisipkan mata-mata PULSE ke ip-down..."
    sed -i '2i STAMP=$(date "+%Y-%m-%d %H:%M:%S")\necho "[$STAMP] DISCONNECT $PEERNAME" >> /etc/ppp/custom/vpn-status.log\nrm -f "/etc/ppp/custom/$PEERNAME.pulse"' /etc/ppp/ip-down
fi

chmod 777 /etc/ppp/custom/ || true

# 5. Handover to original hwdsl2 entrypoint
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
