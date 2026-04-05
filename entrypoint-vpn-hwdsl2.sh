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
    cat << 'EOD' > /etc/ppp/radius/dictionary
ATTRIBUTE User-Name 1 string
ATTRIBUTE Password 2 string
ATTRIBUTE NAS-IP-Address 4 ipaddr
ATTRIBUTE Framed-IP-Address 8 ipaddr
ATTRIBUTE Framed-Protocol 7 integer
VALUE Framed-Protocol PPP 1
EOD
fi

# 3. Modify the hwdsl2 run.sh to inject RADIUS plugin into options.xl2tpd BEFORE starting xl2tpd!
# The script usually execs `/usr/sbin/xl2tpd -D -c /etc/xl2tpd/xl2tpd.conf -p /var/run/xl2tpd.pid`
RADIUS_SO=$(find /usr -name radius.so | head -n 1)

if [ -n "$RADIUS_SO" ]; then
    echo "RADIUS plugin found at $RADIUS_SO. Patching /opt/src/run.sh..."
    
    # We use sed to insert our options right before xl2tpd starts.
    # The hwdsl2 script starts xl2tpd using: '/usr/sbin/xl2tpd' or 'service xl2tpd start'
    # We will just append to options.xl2tpd near the end of the config generation stage.
    
    sed -i "/exec \\/usr\\/sbin\\/xl2tpd/i \\
echo 'plugin $RADIUS_SO' >> /etc/ppp/options.xl2tpd \\
echo 'radius-config-file /etc/ppp/radiusclient.conf' >> /etc/ppp/options.xl2tpd \\
echo 'logfd 1' >> /etc/ppp/options.xl2tpd \\
echo 'debug' >> /etc/ppp/options.xl2tpd \\
" /opt/src/run.sh

    # In case the script uses service xl2tpd start instead of exec
    sed -i "/service xl2tpd start/i \\
echo 'plugin $RADIUS_SO' >> /etc/ppp/options.xl2tpd \\
echo 'radius-config-file /etc/ppp/radiusclient.conf' >> /etc/ppp/options.xl2tpd \\
" /opt/src/run.sh

else
    echo "ERROR: radius.so plugin not found!"
fi

# 4. Execute the original hwdsl2 entrypoint
echo "Handing over control to hwdsl2 run.sh..."
exec /opt/src/run.sh "$@"
