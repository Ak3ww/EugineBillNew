<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil | {{ companyName() }}</title>
    @vite(['resources/css/app.css'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <meta http-equiv="refresh" content="5;url={{ route('order.track', ['number' => $order->order_number]) }}">
</head>
<body class="bg-muted/30 min-h-screen flex items-center justify-center font-sans p-6 selection:bg-primary/20">
    <div class="max-w-md w-full text-center space-y-8 animate-in fade-in zoom-in duration-700">
        <div class="relative">
            <div className="absolute inset-0 bg-primary/20 blur-3xl rounded-full scale-150 animate-pulse"></div>
            <div class="relative bg-white dark:bg-card p-10 rounded-[2.5rem] shadow-2xl border border-border/50">
                <div class="w-20 h-20 bg-primary/10 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                
                <h1 class="text-3xl font-black tracking-tighter text-foreground mb-4 uppercase">Pesanan Diterima!</h1>
                
                <div class="bg-muted/50 p-4 rounded-2xl mb-6">
                    <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground opacity-60 mb-1">Nomor Pesanan Anda</p>
                    <p class="text-xl font-bold text-primary tracking-wider">{{ $order->order_number }}</p>
                </div>
                
                <p class="text-muted-foreground font-medium text-sm leading-relaxed mb-8">
                    Terima kasih <strong>{{ $order->customer_name }}</strong>! Data Anda telah masuk ke sistem kami. Tim admin akan segera menghubungi Anda via WhatsApp.
                </p>

                <a href="{{ route('order.track', ['number' => $order->order_number]) }}" class="inline-flex items-center justify-center w-full py-4 bg-primary text-primary-foreground rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-primary/20 hover:opacity-90 transition-all active:scale-95">
                    Lacak Sekarang
                </a>
                
                <p class="text-[10px] text-muted-foreground mt-6 font-bold uppercase tracking-widest opacity-40">
                    Mengalihkan otomatis dalam 5 detik...
                </p>
            </div>
        </div>
    </div>
</body>
</html>
