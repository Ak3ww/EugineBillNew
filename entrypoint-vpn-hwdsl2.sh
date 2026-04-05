#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 IPsec/L2TP Gateway with RADIUS..."

# 1. Provide dummy environment variables to satisfy hwdsl2 script
# The user will authenticate against RADIUS anyway, but hwdsl2 needs this to generate valid config.
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-"TestingEugine123"}
export VPN_USER=${VPN_USER:-"euginedefault"}
export VPN_PASSWORD=${VPN_PASSWORD:-"euginesecret"}

# 2. Configure RADIUS Client
RADIUS_IP=$(ping -c 1 radius | head -n 1 | grep -E -o "([0-9]{1,3}[\.]){3}[0-9]{1,3}" | head -n 1)
if [ -z "$RADIUS_IP" ]; then
    echo "Warning: Cannot resolve 'radius' hostname. RADIUS might not be ready."
else
    mkdir -p /etc/ppp/radius
    
    # Use standard freeradius-client dictionary installed via apk
    DICT_PATH="/etc/radiusclient/dictionary"
    
    # Fix for FreeRADIUS 3 sending Message-Authenticator (Attribute 80)
    # If the Alpine dictionary doesn't have it, radius.so drops Access-Accept!
    if ! grep -q "Message-Authenticator" $DICT_PATH; then
        echo "ATTRIBUTE Message-Authenticator 80 string" >> $DICT_PATH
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
radius_timeout 10
radius_retries 3
EOR
    echo "$RADIUS_IP  testing123" > /etc/ppp/radius/servers
    chmod 600 /etc/ppp/radius/servers
fi

# 3. Modify the hwdsl2 run.sh to inject RADIUS plugin into options.xl2tpd BEFORE starting xl2tpd!
# The script usually execs `/usr/sbin/xl2tpd -D -c /etc/xl2tpd/xl2tpd.conf -p /var/run/xl2tpd.pid`
RADIUS_SO=$(find /usr -name radius.so | head -n 1)

if [ -n "$RADIUS_SO" ]; then
    echo "RADIUS plugin found at $RADIUS_SO. Starting injection daemon..."
    
    # KITA BUAT KAMERA CCTV (Wrapper PPPD)
    mv /usr/sbin/pppd /usr/sbin/pppd.real
    cat << 'EOW' > /usr/sbin/pppd
#!/bin/sh
# Hapus paksaan CHAP dari xl2tpd agar Mikrotik bebas pakai MSCHAPv2!
ARGS=$(echo "$@" | sed 's/require-chap //g' | sed 's/refuse-pap //g')
echo "PPPD DIPANGGIL: $ARGS" >> /var/log/debug-pppd.log
/usr/sbin/pppd.real $ARGS >> /var/log/debug-pppd.log 2>&1
exit_code=$?
echo "PPPD KELUAR DENGAN KODE: $exit_code" >> /var/log/debug-pppd.log
exit $exit_code
EOW
    chmod +x /usr/sbin/pppd

    # We use a background job to inject our options to options.xl2tpd as soon as the hwdsl2 script creates it.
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
