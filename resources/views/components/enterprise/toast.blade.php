@props([
    'id' => 'toast-container',
])

<div id="{{ $id }}" class="fixed top-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none">
    {{ $slot }}
</div>

<template id="toast-template">
    <div class="toast-item pointer-events-auto min-w-[340px] bg-white/90 backdrop-blur-xl p-4 rounded-2xl border border-slate-200 shadow-layered animate-in fade-in slide-in-from-right-6 flex items-start gap-4 transition-all duration-500 overflow-hidden relative group">
        <!-- Variant Side Accent -->
        <div class="toast-accent absolute inset-y-0 left-0 w-1.5 opacity-80"></div>

        <div class="toast-icon-container flex-shrink-0 mt-0.5 relative z-10 pl-2">
            <!-- Icon injected via JS -->
        </div>

        <div class="flex-grow space-y-0.5 relative z-10">
            <h4 class="toast-title text-[13px] font-outfit font-bold text-saas-text-heading"></h4>
            <p class="toast-message text-[11px] font-geist font-medium text-slate-500 leading-relaxed"></p>
        </div>

        <button class="toast-close text-slate-400 hover:text-saas-text-heading hover:bg-slate-100 p-1.5 rounded-lg transition-all relative z-10">
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
        </button>
    </div>
</template>

@push('scripts')
<script>
    if (typeof window.EnterpriseToast === 'undefined') {
        window.EnterpriseToast = {
            show(title, message, type = 'info') {
                const container = document.getElementById('{{ $id }}');
                if (!container) return; // Guard against missing container
                
                const template = document.getElementById('toast-template');
                if (!template) return;
                
                const content = template.content.cloneNode(true);
                const item = content.querySelector('.toast-item');
                const accent = item.querySelector('.toast-accent');
                
                const variants = {
                    success: { text: 'text-success-emerald', bg: 'bg-success-emerald', icon: 'check-circle-2' },
                    danger: { text: 'text-danger-rose', bg: 'bg-danger-rose', icon: 'alert-octagon' },
                    warning: { text: 'text-warning-amber', bg: 'bg-warning-amber', icon: 'alert-triangle' },
                    info: { text: 'text-brand-indigo', bg: 'bg-brand-indigo', icon: 'info' }
                };

                const config = variants[type] || variants.info;

                accent.classList.add(config.bg);
                item.querySelector('.toast-icon-container').innerHTML = `<i data-lucide="${config.icon}" class="w-5 h-5 ${config.text}"></i>`;
                item.querySelector('.toast-title').textContent = title;
                item.querySelector('.toast-message').textContent = message;

                container.appendChild(item);
                if (typeof lucide !== 'undefined') lucide.createIcons({ strokeWidth: 1.5 });

                const closeBtn = item.querySelector('.toast-close');
                closeBtn.onclick = () => {
                    item.classList.add('opacity-0', 'translate-x-full', 'scale-95');
                    item.classList.replace('duration-500', 'duration-300');
                    setTimeout(() => item.remove(), 400);
                };

                setTimeout(() => { if(item.parentElement) closeBtn.click(); }, 6000);
            }
        };

        // Global Listener for Toast Events
        window.addEventListener('toast', (event) => {
            const { title, message, type } = event.detail;
            window.EnterpriseToast.show(title || 'Notification', message || '', type || 'info');
        });
    }
</script>
@endpush
