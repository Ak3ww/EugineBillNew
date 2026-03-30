#!/bin/bash
set -e

# =================================================================
# 🛡️ EUGINEBILL VPN ORCHESTRATOR (SSTP & WIREGUARD)
# =================================================================

# 1. Aktifkan IP Forwarding
sysctl -w net.ipv4.ip_forward=1

# 2. Persiapan Folder
mkdir -p /var/log/accel-ppp /etc/ppp /etc/stunnel

# 3. Regenerate server.pem (key dulu, cert kemudian)
if [ -f /etc/sstp/server.key ] && [ -f /etc/sstp/server.crt ]; then
    cat /etc/sstp/server.key /etc/sstp/server.crt > /etc/sstp/server.pem
fi

# 4. Buat konfigurasi stunnel (SSL wrapper port 443 → accel-ppp port 8443)
cat > /etc/stunnel/stunnel.conf <<EOF
pid = /var/run/stunnel.pid
foreground = no
debug = 5
output = /var/log/accel-ppp/stunnel.log

[sstp]
accept  = 443
connect = 127.0.0.1:8443
cert    = /etc/sstp/server.crt
key     = /etc/sstp/server.key
CAfile  = /etc/sstp/ca.crt
EOF

# 5. Generate Konfigurasi accel-ppp (plain, tanpa SSL — stunnel yg handle)
cat > /etc/accel-ppp.conf <<EOF
[modules]
log_file
iprange
l2tp
sstp
auth_mschap_v2
ippool
chap-secrets
radius

[log]
log-file=/var/log/accel-ppp/accel-ppp.log
log-emerg=/var/log/accel-ppp/accel-ppp.log
log-fail-file=/var/log/accel-ppp/accel-ppp.log
level=3

[sstp]
bind=127.0.0.1
port=8443
verbose=1

[l2tp]
bind=0.0.0.0
port=1701
verbose=1

[ppp]
verbose=1
min-mtu=1280
mtu=1400
mru=1400
require-mschap-v2=1

[auth]
any-login=0
noauth=0

[ippool]
gw-ip-address=${LOCAL_IP:-192.168.100.1}
range=${REMOTE_IP_RANGE:-192.168.100.2-100}

[chap-secrets]
gw-ip-address=${LOCAL_IP:-192.168.100.1}

[client-ip-range]
0.0.0.0/0
127.0.0.1

[iprange]
0.0.0.0/0
127.0.0.1

[radius]
server=172.20.0.7,testing123,1812,1813
dae-server=0.0.0.0:1700,testing123
verbose=1
timeout=5
max-try=3
EOF

# 6. Tambahkan User ke chap-secrets
if [ ! -z "$USERNAME" ] && [ ! -z "$PASSWORD" ]; then
    echo "\"$USERNAME\" * \"$PASSWORD\" *" > /etc/ppp/chap-secrets
fi

# 7. Jalankan WireGuard (opsional)
if [ -f /etc/wireguard/wg0.conf ]; then
    echo "🚀 Starting WireGuard..."
    wg-quick up wg0 || true
fi

# 8. Jalankan stunnel di background
echo "🔐 Starting stunnel (SSL termination on :443 → :8443)..."
stunnel /etc/stunnel/stunnel.conf

# 9. Jalankan SSTP & L2TP Server (Foreground)
echo "🚀 Starting SSTP & L2TP Server (accel-pppd)..."
exec /usr/sbin/accel-pppd -c /etc/accel-ppp.conf
