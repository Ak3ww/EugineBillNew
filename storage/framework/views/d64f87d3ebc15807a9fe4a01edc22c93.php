<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - <?php echo e(config('app.name', 'EugineBill')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Outfit', sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 2rem; box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1); }
        .gradient-bg { background: radial-gradient(circle at top left, #f8fafc 0%, #e2e8f0 100%); min-height: 100vh; position: relative; overflow: hidden; }
        .floating-orb { position: absolute; border-radius: 50%; filter: blur(50px); z-index: 0; opacity: 0.2; animation: float 10s infinite alternate ease-in-out; }
        @keyframes float { 0% { transform: translate(0, 0); } 100% { transform: translate(50px, 50px); } }
    </style>
</head>
<body class="gradient-bg flex items-center justify-center p-4">
    <!-- Abstract Orbs -->
    <div class="floating-orb w-64 h-64 bg-blue-400 -top-20 -left-20"></div>
    <div class="floating-orb w-80 h-80 bg-indigo-400 -bottom-20 -right-20" style="animation-delay: -5s"></div>

    <div class="glass-card w-full max-w-md p-8 text-center relative z-10 scale-0 animate-[scale-up_0.5s_cubic-bezier(0.16,1,0.3,1)_forwards]">
        <!-- Success Icon -->
        <div class="w-24 h-24 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-3xl mx-auto flex items-center justify-center shadow-lg shadow-emerald-200 mb-8 rotate-12 transition-transform hover:rotate-0 duration-500">
            <i class="fas fa-check text-white text-4xl"></i>
        </div>

        <h1 class="text-3xl font-extrabold text-slate-800 mb-3 tracking-tight">Pembayaran Lunas!</h1>
        <p class="text-slate-600 font-medium mb-1">Terima kasih, tagihan Anda telah terverifikasi.</p>
        <span class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-500 bg-blue-50 px-3 py-1 rounded-full border border-blue-100 mb-10 inline-block">
            Order #<?php echo e($order_id ?? 'N/A'); ?>

        </span>

        <div class="space-y-4">
            <a href="<?php echo e(route('customer.dashboard')); ?>" class="block w-full py-4 bg-slate-900 hover:bg-black text-white rounded-2xl font-bold transition-all transform hover:-translate-y-1 active:scale-95 shadow-xl shadow-slate-200">
                Lanjutkan ke Dashboard
            </a>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-6">
                <i class="fas fa-shield-halved mr-1"></i> Transaksi Aman & Terenkripsi
            </p>
        </div>
    </div>

    <script>
        // Trigger Confetti
        const end = Date.now() + 2 * 1000;
        const colors = ['#10b981', '#3b82f6'];

        (function frame() {
            confetti({
                particleCount: 2,
                angle: 60,
                spread: 55,
                origin: { x: 0 },
                colors: colors
            });
            confetti({
                particleCount: 2,
                angle: 120,
                spread: 55,
                origin: { x: 1 },
                colors: colors
            });

            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
        }());
    </script>

    <style>
        @keyframes scale-up { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</body>
</html>
<?php /**PATH /var/www/resources/views/payment/success.blade.php ENDPATH**/ ?>