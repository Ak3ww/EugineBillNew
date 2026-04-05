#!/bin/bash
set -e

echo "🚀 Starting EugineBill hwdsl2 IPsec/L2TP Gateway with RADIUS..."

# 1. Provide dummy environment variables to satisfy hwdsl2 script
# The user will authenticate against RADIUS anyway, but hwdsl2 needs this to generate valid config.
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-"TestingEugine123"}
export VPN_USER=${VPN_USER:-"euginedefault"}
export VPN_PASSWORD=${VPN_PASSWORD:-"euginesecret"}

# 2. Configure RADIUS Client
RADIUS_IP=$(getent hosts radius | awk '{ print $1 }')
if [ -z "$RADIUS_IP" ]; then
    echo "Warning: Cannot resolve 'radius' hostname. RADIUS might not be ready."
else
    mkdir -p /etc/ppp/radius
    
    cat > /etc/ppp/radiusclient.conf <<EOR
authserver $RADIUS_IP:1812
acctserver $RADIUS_IP:1813
servers /etc/ppp/radius/servers
dictionary /etc/ppp/radius/dictionary
seqfile /var/run/radius.seq
mapfile /etc/ppp/radius/port-id-map
radius_timeout 10
radius_retries 3
EOR
    echo "$RADIUS_IP  testing123" > /etc/ppp/radius/servers
    chmod 600 /etc/ppp/radius/servers

    # Create RADIUS Dictionary (Essential Attributes)
    # Find standard dictionary or download if missing
    SYS_DICT=$(find /etc /usr -type f -name dictionary | grep -E "radius|radiusclient" | head -n 1)
    if [ -n "$SYS_DICT" ]; then
        echo "Using system dictionary at $SYS_DICT"
        DICT_PATH="$SYS_DICT"
    else
        echo "System dictionary not found, fetching standard radiusclient dictionary..."
        wget -qO /etc/ppp/radius/dictionary https://raw.githubusercontent.com/FreeRADIUS/radiusclient-ng/master/dictionary
        wget -qO /etc/ppp/radius/dictionary.microsoft https://raw.githubusercontent.com/FreeRADIUS/radiusclient-ng/master/dictionary.microsoft
        echo "$INCLUDE /etc/ppp/radius/dictionary.microsoft" >> /etc/ppp/radius/dictionary
        DICT_PATH="/etc/ppp/radius/dictionary"
    fi

    cat << EOF > /etc/ppp/radiusclient.conf
auth_order radius
login_tries 4
authserver $RADIUS_IP:1812
acctserver $RADIUS_IP:1813
servers /etc/ppp/radius/servers
dictionary $DICT_PATH
EOF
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
echo "PPPD DIPANGGIL: $@" >> /var/log/debug-pppd.log
/usr/sbin/pppd.real "$@" >> /var/log/debug-pppd.log 2>&1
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
        
        # Override chap dengan mschap-v2 agar sesuai dengan Mikrotik
        sed -i 's/require chap = yes/require authentication = yes/g' /etc/xl2tpd/xl2tpd.conf || true
        sed -i 's/refuse pap = yes//g' /etc/xl2tpd/xl2tpd.conf || true
        
        echo "plugin $RADIUS_SO" >> /etc/ppp/options.xl2tpd
        echo "radius-config-file /etc/ppp/radiusclient.conf" >> /etc/ppp/options.xl2tpd
        echo "require-mschap-v2" >> /etc/ppp/options.xl2tpd
        echo "refuse-chap" >> /etc/ppp/options.xl2tpd
        echo "refuse-pap" >> /etc/ppp/options.xl2tpd
        
        echo "RADIUS Injection complete!"
        
        # Reload xl2tpd configuration just in case
        killall -HUP xl2tpd || true
    ) &

else
    echo "ERROR: radius.so plugin not found!"
fi

# 4. Execute the original hwdsl2 entrypoint
echo "Handing over control to hwdsl2 run.sh..."
exec /opt/src/run.sh "$@"
