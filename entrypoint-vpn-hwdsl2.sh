#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill Bulletproof-Sentinel VPN Server (v24.61)..."

# 1. PRE-CONFIGURATION
mkdir -p /etc/ppp/custom

# 2. BULLETPROOF SENTINEL: Master Orchestrator Hooks (Aggressive Mode)
# We overwrite the main ip-up/ip-down to ensure our log is ALWAYS written.
cat << 'EOM' > /etc/ppp/ip-up
#!/bin/sh
# $1=interface $2=tty $3=speed $4=local_ip $5=remote_ip $6=ipparam
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
IFACE=$1
REMOTE_IP=$5
USER_PARAM=$6

# Detect node identity
[ -z "$USER_PARAM" ] && USER_PARAM="unknown"

# 1. WRITE TO SENTINEL LOG (The Heartbeat)
echo "[$STAMP] CONNECT $USER_PARAM $REMOTE_IP ($IFACE)" >> /etc/ppp/custom/vpn-status.log

# 2. RUN ORIGINAL SCRIPTS IF THEY EXIST (Legacy compatibility)
if [ -d /etc/ppp/ip-up.d ]; then
    for script in /etc/ppp/ip-up.d/*; do
        [ -x "$script" ] && "$script" "$@"
    done
fi
EOM
chmod +x /etc/ppp/ip-up

cat << 'EOM' > /etc/ppp/ip-down
#!/bin/sh
STAMP=$(date '+%Y-%m-%d %H:%M:%S')
USER_PARAM=$6
[ -z "$USER_PARAM" ] && USER_PARAM="unknown"

# 1. WRITE TO SENTINEL LOG
echo "[$STAMP] DISCONNECT $USER_PARAM" >> /etc/ppp/custom/vpn-status.log

# 2. RUN ORIGINAL SCRIPTS
if [ -d /etc/ppp/ip-down.d ]; then
    for script in /etc/ppp/ip-down.d/*; do
        [ -x "$script" ] && "$script" "$@"
    done
fi
EOM
chmod +x /etc/ppp/ip-down

# 3. SMART PPPD WRAPPER (Robust Argument Injection)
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
    # Inject ipparam before other args to ensure it's picked up as $6
    NEW_ARGS="ipparam $USERNAME $NEW_ARGS"
fi
# 3. EXEC Original
exec /usr/sbin/pppd.real $NEW_ARGS
EOW
    chmod +x /usr/sbin/pppd
    touch /etc/ppp/custom/vpn-status.log
    chmod 666 /etc/ppp/custom/vpn-status.log
fi

# 4. Background Monitor & Sync
(
    echo "🛠️ [DEBUG] Menunggu sistem L2TP init (8 detik)..."
    sleep 8
    echo 1 > /proc/sys/net/ipv4/ip_forward || true
    
    while true; do
        if [ -f /etc/ppp/custom/chap-secrets ]; then
            cp -f /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
            chmod 600 /etc/ppp/chap-secrets
        fi
        sleep 10
    done
) &

# 5. Handover
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
