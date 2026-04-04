#!/bin/bash
set -e

# 1. IP Forwarding
sysctl -w net.ipv4.ip_forward=1

# 2. WireGuard Key & Config
mkdir -p /etc/wireguard
[ -f /etc/wireguard/private.key ] || wg genkey | tee /etc/wireguard/private.key | wg pubkey > /etc/wireguard/public.key
cat > /etc/wireguard/wg0.conf <<EOW
[Interface]
PrivateKey = $(cat /etc/wireguard/private.key)
Address = 10.8.0.1/24
ListenPort = 51820
PostUp = iptables -A FORWARD -i wg0 -j ACCEPT; iptables -t nat -A POSTROUTING -o eth0 -j MASQUERADE
EOW

# 3. Konfigurasi XL2TPD
mkdir -p /etc/xl2tpd
cat > /etc/xl2tpd/xl2tpd.conf <<EOC
[global]
port = 1701
[lns default]
ip range = 192.168.100.2-254
local ip = 192.168.100.1
require authentication = no
name = l2tp-euginebill
ppp debug = yes
pppoptfile = /etc/ppp/options.xl2tpd
length bit = yes
EOC

# 4. PPP OPTIONS (RADIUS Plugin)
RADIUS_SO=$(find /usr -name radius.so | head -n 1)
mkdir -p /etc/ppp/radius
cat > /etc/ppp/options.xl2tpd <<EOP
require-mschap-v2
refuse-pap
refuse-eap
nodefaultroute
nobsdcomp
novj
novjccomp
proxyarp
mtu 1400
mru 1400
plugin $RADIUS_SO
radius-config-file /etc/ppp/radiusclient.conf
EOP

# 5. Sinkronisasi Skrip Auto-Detect
cp /usr/local/bin/ip-up /etc/ppp/ip-up
chmod +x /etc/ppp/ip-up

# 6. Konfigurasi RADIUS Client
RADIUS_IP=$(getent hosts radius | awk '{ print $1 }')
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

# Create RADIUS Dictionary (Essential Attributes)
cat << 'EOD' > /etc/ppp/radius/dictionary
ATTRIBUTE User-Name 1 string
ATTRIBUTE Password 2 string
ATTRIBUTE NAS-IP-Address 4 ipaddr
ATTRIBUTE Framed-IP-Address 8 ipaddr
ATTRIBUTE Framed-Protocol 7 integer
VALUE Framed-Protocol PPP 1
EOD

# 7. Jalankan Services
echo "🚀 Starting Integrated VPN Gateway..."
wg-quick up wg0 || true
exec /usr/sbin/xl2tpd -D
