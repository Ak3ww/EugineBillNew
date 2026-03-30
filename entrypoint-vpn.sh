#!/bin/bash
set -e

# =================================================================
# 🛡️ EUGINEBILL VPN ORCHESTRATOR (SSTP & WIREGUARD)
# =================================================================

# 1. Aktifkan IP Forwarding agar traffic bisa mengalir
sysctl -w net.ipv4.ip_forward=1

# 2. Persiapan Folder
mkdir -p /var/log/accel-ppp /etc/ppp

# 3. Regenerate server.pem dengan urutan benar (key dulu, cert kemudian)
if [ -f /etc/sstp/server.key ] && [ -f /etc/sstp/server.crt ]; then
    cat /etc/sstp/server.key /etc/sstp/server.crt > /etc/sstp/server.pem
    echo "✅ server.pem regenerated (key first, cert second)"
fi

# 4. Generate Konfigurasi accel-ppp (SSTP)
cat > /etc/accel-ppp.conf <<EOF
[modules]
log_file
sstp
auth_mschap_v2
ippool
chap-secrets

[log]
log-file=/var/log/accel-ppp/accel-ppp.log
log-emerg=/var/log/accel-ppp/accel-ppp.log
log-fail-file=/var/log/accel-ppp/accel-ppp.log
level=3

[sstp]
bind=0.0.0.0
port=443
ssl-pemfile=/etc/sstp/server.pem
ssl-ca-file=/etc/sstp/ca.crt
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
EOF

# 4. Tambahkan User Default ke chap-secrets
if [ ! -z "$USERNAME" ] && [ ! -z "$PASSWORD" ]; then
    echo "\"$USERNAME\" * \"$PASSWORD\" *" > /etc/ppp/chap-secrets
fi

# 5. Jalankan WireGuard jika file config ada (Optional)
if [ -f /etc/wireguard/wg0.conf ]; then
    echo "🚀 Starting WireGuard..."
    wg-quick up wg0 || true
fi

# 6. Jalankan SSTP Server (Foreground)
echo "🚀 Starting SSTP Server (accel-pppd)..."
exec /usr/sbin/accel-pppd -c /etc/accel-ppp.conf
