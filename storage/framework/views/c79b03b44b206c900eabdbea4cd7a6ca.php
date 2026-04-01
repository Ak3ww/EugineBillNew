<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="turbo-prefetch" content="true">
    <title><?php echo $__env->yieldContent('title', companyName()); ?> - ISP Management System</title>

    <!-- Compiled Assets via Vite -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js (Global so Turbo cache doesn't crash) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js" data-turbo-eval="false"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --color-primary: <?php echo e(themePrimary()); ?>;
            --color-secondary: <?php echo e(themeSecondary()); ?>;
            --color-alabaster: <?php echo e(themeAlabaster()); ?>;
            --color-azure: <?php echo e(themeAzure()); ?>;
        }
        [x-cloak] { display: none !important; }
        
        /* Global UI Cursor Resets to fix Tailwind issues */
        button, a, select, input[type="button"], input[type="submit"], input[type="checkbox"] {
            cursor: pointer !important;
        }
        .copy-target {
            cursor: pointer !important;
        }
        
        /* CSS NProgress & utilities sekarang dikelola terpusat di resources/css/app.css */
    </style>

    <!-- Alpine Framework -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased selection:bg-blue-500 selection:text-white" x-data="{ sidebarOpen: false }">
    
    <!-- Ultra-Polished Global Loading Overlay -->
    <div x-data="{
            isLoading: false,
            init() {
                // Listen to Hotwired Turbo routing events
                document.addEventListener('turbo:visit', () => { this.isLoading = true; });
                document.addEventListener('turbo:load', () => { this.isLoading = false; });
                document.addEventListener('turbo:submit-start', () => { this.isLoading = true; });
                document.addEventListener('turbo:submit-end', () => { this.isLoading = false; });
                
                // Allow manual triggering from JavaScript
                document.addEventListener('app:show-loading', () => { this.isLoading = true; });
                document.addEventListener('app:hide-loading', () => { this.isLoading = false; });
                
                // Emergency timeout (just in case API call hangs over 3 minutes)
                this.$watch('isLoading', val => {
                    if(val) setTimeout(() => { this.isLoading = false; }, 180000);
                });
            }
         }"
         x-cloak
         x-show="isLoading"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 backdrop-blur-none scale-105"
         x-transition:enter-end="opacity-100 backdrop-blur-md scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 backdrop-blur-md scale-100"
         x-transition:leave-end="opacity-0 backdrop-blur-none scale-105"
         class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/60 dark:bg-slate-900/70 backdrop-blur-md"
    >
        <div class="flex flex-col items-center p-8 bg-white/80 dark:bg-slate-800/80 rounded-3xl shadow-2xl backdrop-blur-xl border border-white/40 dark:border-slate-700/50">
            <!-- Modern Spinner -->
            <div class="relative flex justify-center items-center h-16 w-16 drop-shadow-lg">
                <!-- Track -->
                <div class="absolute w-full h-full border-4 border-cyan-100 dark:border-cyan-900/50 rounded-full"></div>
                <!-- Spinning Ring -->
                <div class="absolute w-full h-full border-4 border-cyan-500 rounded-full border-t-transparent animate-spin"></div>
                <!-- Center Logo/Icon Pulse -->
                <i class="fa-solid fa-network-wired text-cyan-600 dark:text-cyan-400 text-xl animate-pulse"></i>
            </div>
            
            <!-- Typewriter Loading Text -->
            <div class="mt-5 flex items-center text-cyan-800 dark:text-cyan-300 font-bold tracking-widest text-sm uppercase">
                Memuat Data
                <span class="flex space-x-1 ml-2">
                   <div class="w-1.5 h-1.5 bg-cyan-500 rounded-full animate-bounce" style="animation-delay: -0.3s"></div>
                   <div class="w-1.5 h-1.5 bg-cyan-500 rounded-full animate-bounce" style="animation-delay: -0.15s"></div>
                   <div class="w-1.5 h-1.5 bg-cyan-500 rounded-full animate-bounce"></div>
                </span>
            </div>
            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 font-medium">Mohon tunggu sebentar...</p>
        </div>
    </div>

    <?php echo $__env->yieldContent('content'); ?>
    
    <!-- SweetAlert2 Flash Messages -->
    <?php if(session('success')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo e(session('success')); ?>',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end'
            });
        });
    </script>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '<?php echo e(session('error')); ?>',
                showConfirmButton: true,
                confirmButtonColor: '#0891b2'
            });
        });
    </script>
    <?php endif; ?>

    <?php if(session('warning')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: '<?php echo e(session('warning')); ?>',
                showConfirmButton: true,
                confirmButtonColor: '#0891b2'
            });
        });
    </script>
    <?php endif; ?>

    <?php if(session('info')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: '<?php echo e(session('info')); ?>',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end'
            });
        });
    </script>
    <?php endif; ?>

    <!-- Global Delete Confirmation Script -->
    <script>
        function confirmDelete(formId, itemName = 'item ini') {
            Swal.fire({
                title: 'Hapus Data?',
                text: 'Apakah Anda yakin ingin menghapus ' + itemName + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        function confirmAction(message, callback) {
            Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0891b2',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed && typeof callback === 'function') {
                    callback();
                }
            });
        }

        function showLoading(message = 'Memproses...') {
            // Kita sudah punya UI Overlay Loading global yang lebih cantik!
            // Kita picu event manual untuk memanggilnya
            document.dispatchEvent(new Event('app:show-loading'));
        }
        
        function hideLoading() {
            document.dispatchEvent(new Event('app:hide-loading'));
        }

        function showSuccess(message, redirect = null) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                if (redirect) {
                    window.location.href = redirect;
                }
            });
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: message,
                confirmButtonColor: '#0891b2'
            });
        }

        function showToast(icon, message) {
            Swal.fire({
                icon: icon,
                title: message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
        
        /* Fitur Copy ke Clipboard Global beserta Notifikasi */
        function copyToClipboard(text) {
            if (!navigator.clipboard || window.isSecureContext === false) {
                const textArea = document.createElement("textarea");
                textArea.value = text;
                textArea.style.position = "fixed";
                textArea.style.left = "-999999px";
                textArea.style.top = "-999999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                try {
                    document.execCommand('copy');
                    _showSuccessToast();
                } catch (err) {
                    alert('Gagal menyalin teks secara otomatis. Silakan salin manual.');
                }
                textArea.remove();
                return;
            }

            navigator.clipboard.writeText(text).then(() => {
                _showSuccessToast();
            }).catch(err => {
                alert('Gagal menyalin teks. Pengaturan keamanan browser mencegahnya.');
            });
        }

        function _showSuccessToast() {
            if(typeof showToast === 'function') {
                showToast('success', 'Berhasil disalin ke Clipboard!');
            } else {
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-4 right-4 bg-gray-800 text-white px-4 py-3 rounded-lg shadow-2xl z-[9999] transition-opacity duration-300 font-bold';
                toast.innerHTML = '<i class="fas fa-check-circle text-green-400 mr-2 text-lg"></i> Berhasil disalin!';
                document.body.appendChild(toast);
                setTimeout(() => { toast.classList.add('opacity-0'); setTimeout(() => toast.remove(), 300); }, 2000);
            }
        }
    </script>
    
    <!-- Global Form Loading State Interceptor -->
    <script>
        document.addEventListener('submit', function(e) {
            // Jika form tersebut memiliki class/admin tertentu yang tidak boleh loading (misal search ajax)
            if (e.target.hasAttribute('data-no-loading')) {
                return;
            }
            showLoading('Mohon tunggu...');
            
            // Pengamanan tombol submit ganda
            const submitButtons = e.target.querySelectorAll('button[type="submit"], input[type="submit"]');
            submitButtons.forEach(btn => {
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                if(!btn.innerHTML.includes('fa-spinner')) {
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>' + btn.innerHTML;
                }
            });
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /var/www/resources/views/layouts/app.blade.php ENDPATH**/ ?>