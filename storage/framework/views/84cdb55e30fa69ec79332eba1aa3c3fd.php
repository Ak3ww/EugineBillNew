<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(companyName()); ?> - <?php echo e($homepage['homepage_tagline'] ?? 'Konektivitas Tanpa Batas'); ?></title>

    <!-- SEO & Metadata -->
    <meta name="description" content="Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical untuk kebutuhan IT dan Digital Anda.">

    <!-- Styles & Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/Landing/main.tsx', 'resources/css/app.css']); ?>
    
    <!-- Fonts (100% 1:1 Parity) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    
    <!-- Initial Config for React Fusion -->
    <script>
        window.landingConfig = {
            companyName: "<?php echo e(companyName()); ?>",
            companyEmail: "<?php echo e(companyEmail()); ?>",
            companyPhone: "<?php echo e(companyPhone()); ?>",
            package_url: "<?php echo e(route('order.create', ['package' => 'REPLACE_ME'])); ?>",
            routes: {
                home: "<?php echo e(route('home')); ?>",
                login: "<?php echo e(route('login')); ?>",
                order: "<?php echo e(route('order.store')); ?>",
            },
            packages: <?php echo json_encode($packages ?? []); ?>,
            content: <?php echo json_encode($content ?? []); ?>

        };
    </script>
</head>
<body class="antialiased selection:bg-primary/10 selection:text-primary overflow-x-hidden bg-background text-foreground saas-theme">
    <div id="root"></div>
</body>
</html>
<?php /**PATH /var/www/resources/views/welcome.blade.php ENDPATH**/ ?>