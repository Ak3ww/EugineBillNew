const express = require('express');
const cors = require('cors');
const { makeWASocket, useMultiFileAuthState, DisconnectReason } = require('@whiskeysockets/baileys');
const pino = require('pino');
const qrcode = require('qrcode-terminal');
const { Telegraf } = require('telegraf');
const { RouterOSAPI } = require('node-routeros');
require('dotenv').config();

const app = express();
app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

let sock;
const TELEGRAM_TOKEN = process.env.TELEGRAM_TOKEN || 'DUMMY_TOKEN';
// const bot = new Telegraf(TELEGRAM_TOKEN); 

async function connectToWhatsApp() {
    const { state, saveCreds } = await useMultiFileAuthState('auth_info_baileys');
    
    sock = makeWASocket({
        auth: state,
        logger: pino({ level: 'silent' }),
        printQRInTerminal: true,
    });

    sock.ev.on('connection.update', (update) => {
        const { connection, lastDisconnect, qr } = update;
        if (connection === 'close') {
            const shouldReconnect = lastDisconnect.error?.output?.statusCode !== DisconnectReason.loggedOut;
            console.log('❌ Connection closed. Reconnecting:', shouldReconnect);
            if (shouldReconnect) {
                setTimeout(connectToWhatsApp, 5000);
            }
        } else if (connection === 'open') {
            console.log('✅ WhatsApp Gateway Connected!');
        }
    });

    sock.ev.on('creds.update', saveCreds);
}

// Mimic Fonnte API endpoint perfectly
app.post('/send', async (req, res) => {
    try {
        const { target, message } = req.body;
        
        if (!target || !message) {
            return res.status(400).json({ status: false, reason: 'Target and message are required' });
        }
        
        // Target format conversion
        let formattedTarget = target.replace(/[^0-9]/g, '');
        if (formattedTarget.startsWith('0')) {
            formattedTarget = '62' + formattedTarget.substring(1);
        }
        const jid = `${formattedTarget}@s.whatsapp.net`;
        
        await sock.sendMessage(jid, { text: message });
        
        res.json({ status: true, detail: 'Message sent successfully' });
    } catch (error) {
        console.error('Error sending message:', error);
        res.status(500).json({ status: false, reason: error.message });
    }
});

// Instant Kick SSH/API trigger from Laravel Webhook
app.post('/kick', async (req, res) => {
    try {
        const { username, router_ip, router_user, router_pass } = req.body;
        if (!username || !router_ip) return res.status(400).json({ error: 'Missing params' });

        const api = new RouterOSAPI({
            host: router_ip,
            user: router_user,
            password: router_pass
        });
        
        await api.connect();
        const active = await api.write('/ppp/active/print', [`?name=${username}`]);
        if (active.length > 0) {
            await api.write('/ppp/active/remove', [`=.id=${active[0]['.id']}`]);
            console.log(`[NAS] Kicked ${username} instantly after invoice paid!`);
        }
        await api.close();
        
        res.json({ success: true });
    } catch (e) {
        console.error('Kick error:', e);
        res.status(500).json({ error: e.message });
    }
});

// Start Express and WhatsApp
const port = process.env.PORT || 3001;
app.listen(port, () => {
    console.log(`🚀 Fusion WAGateway Microservice running on HTTP Port ${port}`);
    connectToWhatsApp();
});
