<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher Batch: Asset Provisioning Hub</title>
    <!-- Outfit for Brand, Geist for Data -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/geist@1.3.0/dist/fonts/geist-mono/style.css">
    <style>
        :root {
            --brand-indigo: #4F46E5;
            --saas-text-heading: #0F172A;
            --saas-text-muted: #64748B;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: #fff;
            color: var(--saas-text-heading);
        }
        
        .voucher-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
            padding: 20px;
        }
        
        .voucher {
            width: 100%;
            aspect-ratio: 1 / 0.65;
            border: 1.5px solid #E2E8F0;
            border-radius: 12px;
            page-break-inside: avoid;
            background: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .voucher::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--brand-indigo);
        }
        
        .voucher-header {
            padding: 8px 12px;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .voucher-header .title {
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--brand-indigo);
            font-style: italic;
        }

        .voucher-header .logo {
            font-size: 9px;
            font-weight: 800;
            font-style: italic;
        }

        .voucher-header .logo span {
            color: var(--brand-indigo);
        }
        
        .voucher-body {
            flex: 1;
            padding: 10px 14px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .data-row {
            display: flex;
            align-items: baseline;
            margin-bottom: 6px;
        }

        .data-row:last-child {
            margin-bottom: 0;
        }

        .data-label {
            font-size: 7px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--saas-text-muted);
            width: 45px;
        }

        .data-value {
            font-family: 'Geist Mono', monospace;
            font-size: 15px;
            font-weight: 800;
            color: var(--saas-text-heading);
            letter-spacing: 0.05em;
        }
        
        .voucher-footer {
            background-color: #F8FAFC;
            padding: 6px 14px;
            border-top: 1px solid #F1F5F9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .tier-info {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .price-tag {
            font-family: 'Geist Mono', monospace;
            font-size: 10px;
            font-weight: 800;
            color: var(--brand-indigo);
        }
        
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .no-print {
                display: none;
            }
            
            .voucher-grid {
                padding: 10mm;
                gap: 5mm;
                display: grid;
                grid-template-columns: repeat(3, 1fr);
            }

            .voucher {
                border: 1px solid #CBD5E1;
            }
        }

        .no-print {
            padding: 32px;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .print-btn {
            background: var(--brand-indigo);
            color: white;
            padding: 12px 32px;
            border-radius: 99px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 12px;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
            transition: all 0.3s ease;
            font-family: 'Outfit', sans-serif;
            font-style: italic;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.4);
        }

        .stats {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--saas-text-muted);
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="print-btn">
            EXEC_PRINT_MANIFEST
        </button>
        <div class="stats">
            Payload Capacity: <?php echo e(count($vouchers)); ?> Authorized Tokens
        </div>
    </div>

    <div class="voucher-grid">
        <?php $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $profileName = is_array($voucher) ? $voucher['profile'] : $voucher->profile_name;
            $username = is_array($voucher) ? $voucher['username'] : $voucher->username;
            $password = is_array($voucher) ? $voucher['password'] : $voucher->password;
            
            $validity = isset($profile) && $profile->validity ? $profile->validity : '';
            $price = isset($profile) && $profile->price ? 'Rp'.number_format($profile->price, 0, ',', '.') : '';
        ?>
        <div class="voucher">
            <div class="voucher-header">
                <span class="logo">Eugine<span>Bill</span></span>
                <span class="title">Hotspot Access</span>
            </div>
            <div class="voucher-body">
                <div class="data-row">
                    <span class="data-label">IDENTITY</span>
                    <span class="data-value"><?php echo e($username); ?></span>
                </div>
                <div class="data-row">
                    <span class="data-label">PROTOCOL</span>
                    <span class="data-value"><?php echo e($password); ?></span>
                </div>
            </div>
            <div class="voucher-footer">
                <span class="tier-info"><?php echo e($profileName); ?> <?php echo e($validity ? '• '.$validity : ''); ?></span>
                <?php if($price): ?>
                    <span class="price-tag"><?php echo e($price); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</body>
</html>
<?php /**PATH /var/www/resources/views/admin/hotspot/print-vouchers.blade.php ENDPATH**/ ?>