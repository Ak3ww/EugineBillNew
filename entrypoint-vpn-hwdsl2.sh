#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 IPsec/L2TP Gateway with RADIUS (Universal Mapping)..."

# 1. Background Guard (INTEL GERILYA)
# Terus memaksa buka pintu Firewall di OUTPUT/INPUT UDP 1812
(
    while true; do
        # Check if rule exists before adding to avoid bloating iptables
        iptables -C OUTPUT -p udp --dport 1812:1813 -j ACCEPT 2>/dev/null || iptables -I OUTPUT -p udp --dport 1812:1813 -j ACCEPT
        iptables -C INPUT -p udp --sport 1812:1813 -j ACCEPT 2>/dev/null || iptables -I INPUT -p udp --sport 1812:1813 -j ACCEPT
        
        # [NEW] NAT Masquerade for Gateway Routing (allow app -> vpn clients)
        iptables -t nat -C POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 172.16.0.0/12 -o ppp+ -j MASQUERADE
        iptables -t nat -C POSTROUTING -s 192.168.42.0/24 -j MASQUERADE 2>/dev/null || iptables -t nat -A POSTROUTING -s 192.168.42.0/24 -j MASQUERADE

        # [NEW] Allow Management API (Mikrotik TCP 8728, 8729) to reach VPN Clients
        iptables -C FORWARD -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I FORWARD -p tcp --dport 8728:8729 -j ACCEPT
        iptables -C OUTPUT -p tcp --dport 8728:8729 -j ACCEPT 2>/dev/null || iptables -I OUTPUT -p tcp --dport 8728:8729 -j ACCEPT
        
        # Ensure IP Forwarding is active in kernel
        echo 1 > /proc/sys/net/ipv4/ip_forward
        
        sleep 5
    done
) &

# 2. Configure RADIUS Client (IP + HOSTNAME FORCE)
# Get the IP and the FQDN to cover all bases in the secret dictionary
PING_OUT=$(ping -c 1 radius | head -n 1)
RADIUS_IP=$(echo "$PING_OUT" | grep -E -o "([0-9]{1,3}[\.]){3}[0-9]{1,3}" | head -n 1)
RADIUS_FQDN=$(echo "$PING_OUT" | cut -d' ' -f4 | sed 's/($//;s/)$//;s/://' | head -n 1)

if [ -z "$RADIUS_IP" ]; then
    echo "Warning: Cannot resolve 'radius'. Using fallback."
    RADIUS_IP="radius"
fi

mkdir -p /etc/ppp/radius

# Ensure dictionary exists
DICT_PATH="/etc/radiusclient/dictionary"
if [ ! -f "$DICT_PATH" ]; then
    DICT_PATH=$(find /usr/share/radiusclient -name dictionary | head -n 1)
    [ -z "$DICT_PATH" ] && DICT_PATH="/etc/radiusclient/dictionary"
fi

# Fix for FreeRADIUS 3 sending Message-Authenticator (Attribute 80)
if [ -f "$DICT_PATH" ] && ! grep -q "Message-Authenticator" "$DICT_PATH"; then
    echo "ATTRIBUTE Message-Authenticator 80 string" >> "$DICT_PATH"
fi

cat > /etc/ppp/radiusclient.conf <<EOR
auth_order radius
login_tries 4
authserver $RADIUS_IP:1812
acctserver $RADIUS_IP:1813
servers /etc/ppp/radius/servers
dictionary $DICT_PATH
seqfile /var/run/radius.seq
mapfile /etc/radiusclient/port-id-map
radius_timeout 5
radius_retries 3
EOR

# KAMUS LENGKAP: Daftarkan rahasia untuk semua kemungkinan identitas!
# Seringkali pppd memanggil dengan IP tapi mencari secret dengan FQDN atau sebaliknya.
{
  echo "$RADIUS_IP  EugineBill_Secure_Core_2026_!@#"
  echo "radius  EugineBill_Secure_Core_2026_!@#"
  [ -n "$RADIUS_FQDN" ] && [ "$RADIUS_FQDN" != "$RADIUS_IP" ] && echo "$RADIUS_FQDN  EugineBill_Secure_Core_2026_!@#"
} > /etc/ppp/radius/servers
chmod 600 /etc/ppp/radius/servers

# 3. Modify the pppd behavior
RADIUS_SO=$(find /usr -name radius.so | head -n 1)

if [ -n "$RADIUS_SO" ]; then
    echo "RADIUS plugin found at $RADIUS_SO. Starting injection daemon..."
    
    # Wrapper for PPPD to remove chap requirements and enable debugging
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# Hapus paksaan CHAP agar Mikrotik bebas pakai PAP!
ARGS=$(echo "$@" | sed 's/require-chap //g' | sed 's/refuse-pap //g')
echo "[UNIVERSAL] PPPD DIPANGGIL: $ARGS" >> /var/log/debug-pppd.log
/usr/sbin/pppd.real $ARGS >> /var/log/debug-pppd.log 2>&1
EOW
    chmod +x /usr/sbin/pppd

    (
        while [ ! -f /etc/ppp/options.xl2tpd ]; do sleep 1; done
        sleep 2
        echo "Injecting RADIUS configuration into options.xl2tpd..."
        
        echo "plugin $RADIUS_SO" >> /etc/ppp/options.xl2tpd
        echo "radius-config-file /etc/ppp/radiusclient.conf" >> /etc/ppp/options.xl2tpd
        echo "require-pap" >> /etc/ppp/options.xl2tpd
        echo "refuse-chap" >> /etc/ppp/options.xl2tpd
        echo "refuse-mschap" >> /etc/ppp/options.xl2tpd
        echo "refuse-mschap-v2" >> /etc/ppp/options.xl2tpd
        
        echo "RADIUS Injection complete!"
        killall -HUP xl2tpd || true
    ) &

else
    echo "ERROR: radius.so plugin not found!"
fi

# 4. Execute the original hwdsl2 entrypoint
echo "Handing over control to hwdsl2 run.sh..."
exec /opt/src/run.sh "$@"
