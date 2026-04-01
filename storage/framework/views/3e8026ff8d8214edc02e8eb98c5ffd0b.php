<?php $__env->startSection('title', 'Settlement Trace — ' . ($invoice->invoice_number ?? 'Invoice')); ?>
<?php $__env->startSection('page-title', 'Financial_Trace'); ?>

<?php $__env->startSection('customer-content'); ?>
<div class="max-w-4xl mx-auto space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="paymentHandler()">
    <!-- Navigation Matrix -->
    <div class="flex items-center justify-between px-2">
        <a href="<?php echo e(route('customer.invoices')); ?>" class="flex items-center gap-3 text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest hover:text-brand-indigo transition-all group">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> BACK_TO_LEDGER
        </a>
        <div class="flex items-center gap-5">
            <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">TRACE_STATE:</span>
            <?php if($invoice->status == 'paid'): ?>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'success','size' => 'sm','class' => 'px-8 !rounded-lg !tracking-widest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success','size' => 'sm','class' => 'px-8 !rounded-lg !tracking-widest']); ?>SETTLED <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
            <?php else: ?>
                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'danger','size' => 'sm','class' => 'px-8 !rounded-lg !tracking-widest']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'danger','size' => 'sm','class' => 'px-8 !rounded-lg !tracking-widest']); ?>UNSETTLED_PENDING <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Settlement Container (The Receipt) -->
    <div class="bg-white border border-slate-200/60 rounded-[3.5rem] overflow-hidden shadow-premium group">
        <!-- Receipt Header -->
        <div class="relative bg-slate-50 border-b border-slate-200/60 p-10 lg:p-14 overflow-hidden">
            <div class="absolute -top-24 -right-24 w-80 h-80 bg-brand-indigo/5 rounded-full blur-[100px] group-hover:rotate-12 transition-transform duration-1000"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-12">
                <div class="space-y-4">
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.4em] mb-2 leading-none">Invoicing Packet ID</p>
                    <h1 class="text-4xl lg:text-5xl font-plus-jakarta font-black tracking-tight text-saas-text-heading uppercase leading-none"><?php echo e($invoice->invoice_number); ?></h1>
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-2 bg-brand-indigo rounded-full shadow-glow-indigo"></div>
                        <span class="text-[11px] font-plus-jakarta font-black text-saas-text-muted uppercase tracking-widest tabular-nums"><?php echo e(\Carbon\Carbon::parse($invoice->created_at)->format('d M Y • H:i')); ?></span>
                    </div>
                </div>
                <div class="text-left md:text-right space-y-4">
                    <p class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.4em] mb-2 leading-none">Net_Settlement_Value</p>
                    <p class="text-6xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter leading-none tabular-nums">
                        <span class="text-2xl text-brand-indigo/30 mr-2 uppercase font-plus-jakarta">Rp</span><?php echo e(number_format($invoice->total_amount, 0, ',', '.')); ?>

                    </p>
                </div>
            </div>
        </div>

        <div class="p-10 lg:p-14 space-y-14">
            <!-- Provisioning Matrix -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 bg-slate-50 border border-slate-200/60 p-10 rounded-[2.5rem] shadow-inner/soft">
                <div class="space-y-8">
                    <div class="space-y-3">
                        <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Provisioning_Tier</p>
                        <p class="text-lg font-plus-jakarta font-black text-saas-text-heading uppercase leading-none"><?php echo e($invoice->package->name ?? 'Enterprise_Fiber'); ?></p>
                    </div>
                    <div class="space-y-3">
                        <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Effective_Bandwidth</p>
                        <p class="text-lg font-plus-jakarta font-black text-brand-indigo uppercase leading-none"><?php echo e($invoice->package->speed ?? 'Upto 10Mbps'); ?></p>
                    </div>
                </div>
                <div class="space-y-8 md:text-right">
                    <div class="space-y-3">
                        <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Contract_Deadlock_Date</p>
                        <p class="text-lg font-plus-jakarta font-black text-danger-rose uppercase leading-none"><?php echo e(\Carbon\Carbon::parse($invoice->due_date)->format('d M Y')); ?></p>
                    </div>
                    <div class="space-y-3">
                        <p class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest leading-none">Subscription_Epoch</p>
                        <p class="text-lg font-plus-jakarta font-black text-saas-text-heading uppercase leading-none"><?php echo e($invoice->period ?? \Carbon\Carbon::parse($invoice->created_at)->format('F Y')); ?></p>
                    </div>
                </div>
            </div>

            <?php if($invoice->status === 'unpaid'): ?>
                <!-- Gateway Controller -->
                <div x-show="!paymentLoading && !instructionData" class="space-y-12 animate-in fade-in">
                    <div class="flex items-center gap-6">
                        <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 text-brand-indigo rounded-2xl flex items-center justify-center shadow-sm">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-[14px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">Immediate Settlement Gateway</h3>
                            <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1.5 leading-none">Select a financial protocol for atomic activation.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- QRIS Node -->
                        <button @click="startCharge('qris')" class="group relative overflow-hidden p-12 bg-white rounded-[3rem] border border-slate-200/60 hover:border-brand-indigo/30 hover:bg-slate-50/50 transition-all flex items-center gap-10 shadow-sm active:scale-95">
                            <div class="w-20 h-20 bg-brand-indigo shadow-layered-indigo text-white rounded-3xl flex items-center justify-center shrink-0 group-hover:rotate-12 transition-transform duration-500">
                                <i data-lucide="qr-code" class="w-10 h-10"></i>
                            </div>
                            <div class="flex-1 text-left">
                                <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">QRIS_PROTOCOL</p>
                                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-2 leading-none">Universal E-Wallet Access</p>
                            </div>
                        </button>

                        <!-- Bank VA Node -->
                        <button class="group relative overflow-hidden p-12 bg-white rounded-[3rem] border border-slate-200/60 hover:border-brand-indigo/30 hover:bg-slate-50/50 transition-all flex items-center gap-10 shadow-sm active:scale-95">
                            <div class="w-20 h-20 bg-slate-50 border border-slate-200/60 text-brand-indigo rounded-3xl flex items-center justify-center shrink-0 group-hover:-translate-y-2 transition-transform duration-500 shadow-inner/soft">
                                <i data-lucide="landmark" class="w-10 h-10"></i>
                            </div>
                            <div class="flex-1 text-left">
                                <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">INTERNAL_VA</p>
                                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-2 leading-none">Direct Banking Settlement</p>
                            </div>
                        </button>
                    </div>

                    <!-- Rapid Bank Selector -->
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-6">
                        <template x-for="bank in banks">
                            <button @click="startCharge('bank_transfer', bank.id)" class="group flex flex-col items-center p-8 bg-slate-50 border border-slate-200/40 rounded-[2rem] hover:border-brand-indigo/30 hover:bg-white transition-all cursor-pointer shadow-sm/soft active:scale-95">
                                <div :class="`w-10 h-10 ${bank.color} rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform font-plus-jakarta font-black text-[10px] shadow-sm uppercase`" x-text="bank.name"></div>
                                <span class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest group-hover:text-brand-indigo transition-colors" x-text="bank.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Async Payload Loading -->
                <div class="py-48 text-center space-y-10" x-show="paymentLoading" x-cloak>
                    <div class="relative w-24 h-24 mx-auto">
                         <div class="absolute inset-0 border-[8px] border-brand-indigo/5 rounded-full"></div>
                         <div class="absolute inset-0 border-[8px] border-transparent border-t-brand-indigo rounded-full animate-spin"></div>
                         <i data-lucide="shield-check" class="absolute inset-0 m-auto w-10 h-10 text-brand-indigo animate-pulse"></i>
                    </div>
                    <div class="space-y-4">
                        <p class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase tracking-[0.5em]">Orchestrating Request</p>
                        <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest opacity-70">TLS_1.3 Secure Triage Active</p>
                    </div>
                </div>

                <!-- Instruction Matrix Hub -->
                <div x-show="instructionData" x-cloak class="space-y-12 animate-in fade-in">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-warning-amber/5 border border-warning-amber/10 text-warning-amber rounded-2xl flex items-center justify-center shadow-sm">
                                <i data-lucide="info" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="text-[14px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">Settlement Directives</h3>
                                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1.5 leading-none">Execute payment following the parameters below.</p>
                            </div>
                        </div>
                        <button @click="instructionData = null" class="px-8 py-3.5 bg-slate-50 text-slate-400 hover:text-danger-rose border border-slate-200 rounded-xl text-[10px] font-montserrat font-black uppercase tracking-widest transition-all shadow-sm">TERMINATE_REQUEST</button>
                    </div>

                    <!-- QRIS Payload Display -->
                    <template x-if="instructionData && instructionData.payment_type === 'qris'">
                        <div class="flex flex-col items-center space-y-12">
                            <div class="p-14 bg-white rounded-[4rem] relative group border border-slate-200/60 shadow-premium overflow-hidden">
                                <div class="absolute inset-0 bg-brand-indigo/[0.01]"></div>
                                <template x-for="action in instructionData.actions">
                                    <template x-if="action.name === 'generate-qr-code'">
                                        <img :src="action.url" id="qris-image" class="w-80 h-80 object-contain relative z-10" />
                                    </template>
                                </template>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 w-full max-w-xl">
                                <button @click="downloadQR()" class="px-10 py-6 bg-brand-indigo text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-indigo hover:scale-105 transition-all flex items-center justify-center gap-4">
                                    <i data-lucide="download" class="w-5 h-5"></i> SAVE_QR_PACKET
                                </button>
                                <button @click="window.location.reload()" class="px-10 py-6 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl hover:text-brand-indigo hover:border-brand-indigo/30 transition-all flex items-center justify-center gap-4 shadow-sm">
                                    <i data-lucide="refresh-cw" class="w-5 h-5"></i> SYNC_STATUS
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- VA Payload Display -->
                    <template x-if="instructionData && instructionData.va_numbers">
                        <div class="space-y-12">
                            <div class="relative bg-slate-50 border border-slate-200/60 p-16 lg:p-24 rounded-[4.5rem] text-center overflow-hidden shadow-inner/soft">
                                <div class="absolute inset-0 bg-brand-indigo/[0.02]"></div>
                                <p class="relative z-10 text-[11px] font-montserrat font-black text-slate-400 uppercase tracking-[0.5em] mb-10" x-text="`DEDICATED_VA • ${instructionData.va_numbers[0].bank.toUpperCase()}`"></p>
                                <h4 class="relative z-10 text-6xl lg:text-7xl font-plus-jakarta font-black text-saas-text-heading tracking-[0.1em] mb-14" x-text="instructionData.va_numbers[0].va_number"></h4>
                                <button @click="copyToClipboard(instructionData.va_numbers[0].va_number)" class="px-12 py-6 bg-white border border-slate-200 text-brand-indigo font-montserrat font-black text-[11px] uppercase tracking-widest rounded-2xl shadow-premium hover:scale-105 transition-all flex items-center justify-center gap-4 mx-auto relative z-10">
                                    <i data-lucide="copy" class="w-5 h-5"></i> CLONE_VA_CODE
                                </button>
                            </div>
                            
                            <div class="p-12 bg-white border border-slate-200/60 rounded-[3.5rem] space-y-10 shadow-sm">
                                <h5 class="text-[12px] font-plus-jakarta font-black text-saas-text-heading uppercase tracking-[0.3em]">Protocol Execution Protocol:</h5>
                                <div class="space-y-5">
                                    <div class="flex items-center gap-6 p-6 bg-slate-50 border border-slate-200/40 rounded-3xl">
                                        <div class="w-10 h-10 bg-brand-indigo text-white rounded-xl flex items-center justify-center text-[12px] font-plus-jakarta font-black shadow-layered-indigo">01</div>
                                        <p class="text-[13px] text-saas-text-muted font-montserrat font-bold uppercase tracking-tight">Initialize M-Banking/Terminal session</p>
                                    </div>
                                    <div class="flex items-center gap-6 p-6 bg-slate-50 border border-slate-200/40 rounded-3xl">
                                        <div class="w-10 h-10 bg-brand-indigo text-white rounded-xl flex items-center justify-center text-[12px] font-plus-jakarta font-black shadow-layered-indigo">02</div>
                                        <p class="text-[13px] text-saas-text-muted font-montserrat font-bold uppercase tracking-tight">Navigate to <span class="text-saas-text-heading font-black">TRANSFER / VIRTUAL_ACCOUNT</span> controller</p>
                                    </div>
                                    <div class="flex items-center gap-6 p-6 bg-slate-50 border border-slate-200/40 rounded-3xl">
                                        <div class="w-10 h-10 bg-brand-indigo text-white rounded-xl flex items-center justify-center text-[12px] font-plus-jakarta font-black shadow-layered-indigo">03</div>
                                        <p class="text-[13px] text-saas-text-muted font-montserrat font-bold uppercase tracking-tight">Input assigned VA trace and verify settlement value</p>
                                    </div>
                                </div>
                            </div>
                            <button @click="window.location.reload()" class="w-full py-7 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[11px] uppercase tracking-widest rounded-[2.5rem] hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm">I_HAVE_EXECUTED_PAYMENT</button>
                        </div>
                    </template>
                </div>
            <?php else: ?>
                <!-- Settled State Hero -->
                <div class="bg-success-emerald/[0.02] p-16 lg:p-24 rounded-[4.5rem] border border-success-emerald/10 flex flex-col items-center text-center space-y-12 shadow-inner/soft animate-in relative overflow-hidden">
                    <div class="absolute inset-0 bg-success-emerald/[0.01]"></div>
                    <div class="relative z-10 w-32 h-32 bg-white border border-success-emerald/10 text-success-emerald rounded-[3rem] flex items-center justify-center shadow-premium scale-110">
                        <i data-lucide="shield-check" class="w-16 h-16" style="stroke-width: 2.5"></i>
                    </div>
                    <div class="space-y-6 relative z-10">
                        <h3 class="text-4xl lg:text-5xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase">Settlement Confirmed</h3>
                        <p class="text-[13px] text-saas-text-muted font-montserrat font-bold leading-relaxed max-w-md mx-auto uppercase tracking-tighter">Our real-time financial controller has validated this packet. Your provisioning node remains in high-availability state.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-6 relative z-10">
                        <button class="px-12 py-5 bg-brand-indigo text-white font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-layered-indigo hover:scale-105 transition-all flex items-center justify-center gap-4">
                            <i data-lucide="printer" class="w-5 h-5"></i> PRINT_REVENUE_TRACE
                        </button>
                        <button class="px-12 py-5 bg-white border border-slate-200 text-slate-400 font-montserrat font-black text-[10px] uppercase tracking-widest rounded-2xl hover:text-brand-indigo transition-all flex items-center justify-center gap-4 shadow-sm">
                            <i data-lucide="download" class="w-5 h-5"></i> DOWNLOAD_PACKET_JSON
                        </button>
                    </div>
                    <i data-lucide="shield-check" class="absolute -right-20 -bottom-20 w-80 h-80 text-success-emerald opacity-[0.03] pointer-events-none rotate-12"></i>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function paymentHandler() {
        return {
            paymentLoading: false,
            instructionData: null,
            banks: [
                { id: 'bca', name: 'BCA', color: 'bg-indigo-900 text-white' },
                { id: 'bni', name: 'BNI', color: 'bg-orange-500 text-white' },
                { id: 'bri', name: 'BRI', color: 'bg-blue-600 text-white' },
                { id: 'mandiri', name: 'MDR', color: 'bg-amber-400 text-slate-900' },
                { id: 'bsi', name: 'BSI', color: 'bg-teal-600 text-white' },
                { id: 'cimb', name: 'CMB', color: 'bg-rose-600 text-white' },
            ],
            async startCharge(type, bank = null) {
                this.paymentLoading = true;
                this.instructionData = null;

                try {
                    const response = await fetch('<?php echo e(route("customer.direct-charge", $invoice->id)); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                        },
                        body: JSON.stringify({
                            payment_type: type === 'qris' ? 'qris' : 'bank_transfer',
                            bank: bank
                        })
                    });

                    const result = await response.json();
                    
                    if (result.success) {
                        this.instructionData = result.data;
                        this.$nextTick(() => {
                            if (window.lucide) lucide.createIcons();
                            window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
                        });
                    } else {
                        alert('X-Gateway_Error: ' + (result.message || 'Fatal Response Trace'));
                    }
                } catch (e) {
                    alert('X-Connectivity_Loss: Check internal signal hub.');
                } finally {
                    this.paymentLoading = false;
                }
            },
            async downloadQR() {
                const img = document.getElementById('qris-image');
                if (!img) return;

                try {
                    const response = await fetch(img.src);
                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = 'QRIS-SETTLEMENT-<?php echo e($invoice->invoice_number); ?>.png';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                } catch (e) {
                    window.open(img.src, '_blank');
                }
            }
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/customer/invoice-show.blade.php ENDPATH**/ ?>