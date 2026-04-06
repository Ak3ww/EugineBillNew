#!/bin/bash
set -e
echo "🚀 [BOOT] Memulai EugineBill High-Performance VPN Server..."

# Background Monitor & Sanitizer
(
    echo "🛠️ [DEBUG] Menunggu sistem L2TP init (8 detik)..."
    sleep 8
    
    echo "🛠️ [DEBUG] Mengaktifkan IP Forwarding..."
    echo 1 > /proc/sys/net/ipv4/ip_forward || echo "⚠️ [WARN] Gagal akses /proc/sys (Abaikan jika privileged)"
    
    echo "🛠️ [DEBUG] Sinkronisasi Chap-Secrets..."
    if [ -f /etc/ppp/custom/chap-secrets ]; then
        cp -f /etc/ppp/custom/chap-secrets /etc/ppp/chap-secrets
        chmod 600 /etc/ppp/chap-secrets
        echo "✅ [SUCCESS] Buku Absen (chap-secrets) diperbarui: $(grep node_ /etc/ppp/chap-secrets | wc -l) router terdaftar."
    else
        echo "⚠️ [WARN] File kustom /etc/ppp/custom/chap-secrets tidak ditemukan!"
    fi

    echo "🛠️ [DEBUG] Mensterilkan options.xl2tpd dari gangguan log..."
    if [ -f /etc/ppp/options.xl2tpd ]; then
        # Buang semua kata yang bukan opsi pppd (seperti 'Using' log)
        sed -i '/[Uu]sing/d' /etc/ppp/options.xl2tpd
        sed -i '/[Xx]l2tpd/d' /etc/ppp/options.xl2tpd
        
        # Paksa log ke stdout agar terlihat di Docker logs
        if ! grep -q "debug" /etc/ppp/options.xl2tpd; then
            echo "debug" >> /etc/ppp/options.xl2tpd
            echo "dump" >> /etc/ppp/options.xl2tpd
        fi
        echo "✅ [SUCCESS] Konfigurasi L2TP sudah steril dan siap tempur!"
    else
        echo "❌ [ERROR] File /etc/ppp/options.xl2tpd tidak ditemukan! PPP mungkin gagal start."
    fi

    echo "📡 [READY] Mesin VPN EugineBill siap menerima koneksi."
) &

# Handover to original hwdsl2 entrypoint
export VPN_USER=${VPN_USER:-euginedefault}
export VPN_PASSWORD=${VPN_PASSWORD:-euginesecret}
export VPN_IPSEC_PSK=${VPN_IPSEC_PSK:-TestingEugine123}

exec /opt/src/run.sh
