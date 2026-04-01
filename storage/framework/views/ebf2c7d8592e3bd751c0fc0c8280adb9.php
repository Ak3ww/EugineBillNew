<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran Tagihan - <?php echo e(config('app.name', 'EugineBill')); ?></title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .checkout-container {
            width: 100%;
            max-width: 500px;
            padding: 1rem;
        }
        
        .card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
            text-align: center;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .invoice-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: #60a5fa;
            text-align: center;
            margin-bottom: 0.5rem;
        }
        
        .invoice-label {
            color: #94a3b8;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }
        
        .invoice-value {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #334155;
            padding-bottom: 0.75rem;
            margin-bottom: 0.75rem;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 2rem;
        }
        
        .btn-pay {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.875rem 1.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
        }
        
        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.4);
        }
        
        .company-logo {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
    </style>
    
    <!-- Midtrans Snap.js -->
    <?php if($isProduction): ?>
        <script type="text/javascript" src="https://app.midtrans.com/snap/snap.js" data-client-key="<?php echo e($clientKey); ?>"></script>
    <?php else: ?>
        <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo e($clientKey); ?>"></script>
    <?php endif; ?>
</head>
<body>

<div class="checkout-container">
    <div class="card">
        <div class="card-header">
            <div class="company-logo"><i class="bi bi-wifi"></i></div>
            <h4 class="mb-0"><?php echo e(config('app.name', 'EugineBill')); ?></h4>
            <p class="mb-0 text-white-50">Pembayaran Layanan Internet</p>
        </div>
        
        <div class="card-body">
            <?php if(session('error')): ?>
                <div class="alert alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="text-center mb-4">
                <div class="invoice-label">Total Tagihan</div>
                <div class="invoice-amount">Rp <?php echo e(number_format($invoice->total_amount, 0, ',', '.')); ?></div>
            </div>
            
            <div class="detail-row">
                <span class="invoice-label">No. Tagihan</span>
                <span class="invoice-value">INV-<?php echo e($invoice->id); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="invoice-label">Pelanggan</span>
                <span class="invoice-value"><?php echo e($invoice->customer->name ?? 'Pelanggan'); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="invoice-label">Keterangan</span>
                <span class="invoice-value text-end"><?php echo e($invoice->description ?? 'Tagihan Internet'); ?></span>
            </div>
            
            <button id="pay-button" class="btn btn-primary btn-pay mt-4">
                <i class="bi bi-credit-card me-2"></i> Bayar Sekarang
            </button>
            <div class="text-center mt-3 small text-muted">
                <i class="bi bi-lock-fill me-1"></i> Pembayaran aman dilindungi enkripsi SSL.
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('pay-button').onclick = function(){
        // SnapToken acquired from backend
        window.snap.pay('<?php echo e($snapToken); ?>', {
            // Optional callbacks
            onSuccess: function(result){
                console.log('Payment success:', result);
                window.location.href = "<?php echo e(url('/')); ?>"; // Redirect after success
            },
            onPending: function(result){
                console.log('Payment pending:', result);
            },
            onError: function(result){
                console.error('Payment error:', result);
                alert('Pembayaran gagal atau dibatalkan.');
            },
            onClose: function(){
                console.log('Customer closed the popup without finishing the payment');
            }
        });
    };
</script>

</body>
</html>
<?php /**PATH /var/www/resources/views/payment/checkout.blade.php ENDPATH**/ ?>