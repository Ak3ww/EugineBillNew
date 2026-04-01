<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran Gagal - <?php echo e(config('app.name', 'EugineBill')); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background-color: #1e293b; border: 1px solid #334155; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5); padding: 3rem 2rem; text-align: center; max-width: 400px; width: 100%; }
        .failed-icon { font-size: 5rem; color: #ef4444; margin-bottom: 1rem; animation: shake 0.5s ease-in-out; }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-10px); } 75% { transform: translateX(10px); } }
        .btn-home { background: transparent; border: 1px solid #3b82f6; padding: 0.75rem 1.5rem; border-radius: 0.5rem; color: #3b82f6; text-decoration: none; font-weight: 600; display: inline-block; margin-top: 1.5rem; width: 100%; transition: all 0.2s; }
        .btn-home:hover { background: #3b82f6; color: white; }
    </style>
</head>
<body>
    <div class="card">
        <i class="bi bi-x-circle-fill failed-icon"></i>
        <h3 class="mb-3">Pembayaran Belum Selesai</h3>
        <p class="text-secondary mb-0">Pembayaran dibatalkan, terputus, atau telah kedaluwarsa. Silakan ulangi proses pembayaran dari awal.</p>
        <a href="<?php echo e(url('/')); ?>" class="btn-home">Kembali ke Beranda</a>
    </div>
</body>
</html>
<?php /**PATH /var/www/resources/views/payment/failed.blade.php ENDPATH**/ ?>