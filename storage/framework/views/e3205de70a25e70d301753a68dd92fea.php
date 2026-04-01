<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIGRATION_REPORT: <?php echo e($syncType); ?> Convergence</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&family=Geist+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        outfit: ['Outfit', 'sans-serif'],
                        mono: ['Geist Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            indigo: '#4F46E5',
                        },
                        saas: {
                            text: {
                                heading: '#0F172A',
                                muted: '#64748B',
                            }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            body { 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact;
                background-color: white !important;
            }
            @page { 
                margin: 0; 
                size: A4 portrait; 
            }
            .no-print {
                display: none !important;
            }
            .print-break-inside-avoid {
                page-break-inside: avoid;
            }
        }
        
        .shadow-layered {
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1), 0 10px 15px -3px rgb(0 0 0 / 0.05);
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-saas-text-heading antialiased" onload="setTimeout(() => window.print(), 800)">
    
    <div class="max-w-[210mm] mx-auto bg-white min-h-[297mm] shadow-layered print:shadow-none print:mt-0 mt-8 mb-8 overflow-hidden relative">
        <!-- Brand Accent Bar -->
        <div class="h-2 bg-brand-indigo w-full"></div>
        
        <div class="p-16">
            <!-- Header Strategy -->
            <div class="flex justify-between items-start border-b border-slate-100 pb-12 mb-12">
                <div class="space-y-4">
                    <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                        <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Operational Audit Log</span>
                    </div>
                    <h1 class="text-4xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Migration<br><span class="text-brand-indigo">Convergence</span></h1>
                    <p class="text-[12px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                        Module: <?php echo e($syncType); ?> Infrastructure Handover
                    </p>
                </div>
                
                <div class="text-right space-y-2">
                    <span class="text-[10px] font-outfit font-extrabold text-slate-300 uppercase tracking-widest italic leading-none block">EXECUTION_DATE</span>
                    <span class="text-lg font-geist font-black text-saas-text-heading italic tracking-tighter block leading-none underline decoration-brand-indigo/30 decoration-2 underline-offset-4"><?php echo e($date); ?></span>
                    <div class="pt-4 flex justify-end">
                        <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Field Protocol Instructions -->
            <div class="bg-slate-50 border border-slate-200 rounded-[2.5rem] p-10 mb-12 relative overflow-hidden print-break-inside-avoid">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-brand-indigo/[0.03] rounded-full blur-2xl"></div>
                
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-brand-indigo shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h2 class="text-lg font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tight">FIELD_DIPATCH_PROTOCOL <span class="text-brand-indigo">(TECHNICIAN_GUIDE)</span></h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-4">
                        <div class="flex gap-4">
                            <span class="text-2xl font-geist font-black text-brand-indigo italic leading-none shrink-0 opacity-20">01.</span>
                            <p class="text-[11px] font-geist font-bold text-saas-text-muted leading-relaxed uppercase tracking-widest italic opacity-80">
                                Access customer <strong class="text-saas-text-heading">ONT/Router</strong> via the identified <strong class="text-brand-indigo">Remote Address</strong>.
                            </p>
                        </div>
                        <div class="flex gap-4">
                            <span class="text-2xl font-geist font-black text-brand-indigo italic leading-none shrink-0 opacity-20">02.</span>
                            <p class="text-[11px] font-geist font-bold text-saas-text-muted leading-relaxed uppercase tracking-widest italic opacity-80">
                                Transition authentication credentials to the new <strong class="text-brand-indigo">UID Target</strong> provided in the ledger below.
                            </p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex gap-4">
                            <span class="text-2xl font-geist font-black text-brand-indigo italic leading-none shrink-0 opacity-20">03.</span>
                            <p class="text-[11px] font-geist font-bold text-saas-text-muted leading-relaxed uppercase tracking-widest italic opacity-80">
                                Maintain existing password entropy. Force re-dial to verify <strong class="text-brand-indigo">RADIUS Core</strong> handshake.
                            </p>
                        </div>
                        <div class="flex gap-4">
                            <span class="text-2xl font-geist font-black text-brand-indigo italic leading-none shrink-0 opacity-20">04.</span>
                            <p class="text-[11px] font-geist font-bold text-saas-text-muted leading-relaxed uppercase tracking-widest italic opacity-80">
                                Once verified, decommission the legacy local secret on the NAS node.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Handover Ledger -->
            <div class="border border-slate-200 rounded-[3rem] overflow-hidden shadow-sm">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="py-5 px-8 text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic w-16 text-center">ID</th>
                            <th class="py-5 px-8 text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Asset / Identity</th>
                            <th class="py-5 px-8 text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Legacy UID</th>
                            <th class="py-5 px-8 text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic">Core UID Target</th>
                            <th class="py-5 px-8 text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic text-right">Remote Access (IP)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $reportData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-slate-50 transition-all print-break-inside-avoid">
                            <td class="py-5 px-8 text-[10px] font-geist font-bold text-slate-300 italic text-center"><?php echo e(str_pad($index + 1, 3, '0', STR_PAD_LEFT)); ?></td>
                            <td class="py-5 px-8">
                                <span class="text-[12px] font-outfit font-extrabold text-saas-text-heading italic uppercase tracking-tight"><?php echo e($data['customer_name']); ?></span>
                            </td>
                            <td class="py-5 px-8">
                                <span class="text-[11px] font-geist font-bold text-slate-300 line-through italic uppercase tracking-tighter"><?php echo e($data['old_username']); ?></span>
                            </td>
                            <td class="py-5 px-8">
                                <div class="inline-flex items-center gap-2 px-3 py-1 bg-brand-indigo/5 border border-brand-indigo/10 rounded-lg">
                                    <span class="text-[12px] font-geist font-black text-brand-indigo uppercase tracking-tight italic"><?php echo e($data['new_uid']); ?></span>
                                </div>
                            </td>
                            <td class="py-5 px-8 text-right">
                                <span class="text-[12px] font-geist font-black text-saas-text-heading font-mono italic underline decoration-slate-200 underline-offset-4 decoration-dashed"><?php echo e($data['remote_address']); ?></span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <!-- Footer Strategy -->
            <div class="mt-20 flex flex-col items-center gap-6 opacity-30 select-none pointer-events-none">
                <div class="h-px bg-slate-200 w-full mb-4"></div>
                <div class="flex items-center gap-4">
                    <div class="w-8 h-8 rounded-full border border-slate-300 flex items-center justify-center font-outfit font-black text-[10px]">E</div>
                    <span class="text-[10px] font-outfit font-extrabold uppercase tracking-[0.4em] italic">Eugine Light &bull; Migration Audit V2</span>
                </div>
                <p class="text-[9px] font-geist font-bold text-saas-text-muted uppercase tracking-widest italic text-center max-w-lg leading-relaxed">
                    This document serves as an operational artifact generated by the Network Convergence Engine. Unauthorized replication or distribution may compromise infrastructure security protocols.
                </p>
                <div class="mt-4 flex gap-2">
                    <div class="w-1.5 h-1.5 rounded-full bg-slate-200"></div>
                    <div class="w-1.5 h-1.5 rounded-full bg-slate-200"></div>
                    <div class="w-1.5 h-1.5 rounded-full bg-slate-200"></div>
                </div>
            </div>
        </div>
        
        <!-- Document Stamp Top Right -->
        <div class="absolute -right-20 top-20 rotate-45 opacity-[0.03] select-none pointer-events-none">
            <span class="text-9xl font-outfit font-black uppercase tracking-tighter">CERTIFIED</span>
        </div>
    </div>

    <!-- Floating Print Button -->
    <button onclick="window.print()" class="no-print fixed bottom-12 right-12 bg-saas-text-heading text-white w-16 h-16 rounded-full shadow-2xl hover:scale-110 transition-transform flex items-center justify-center z-[200]">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
    </button>
</body>
</html>
<?php /**PATH /var/www/resources/views/admin/mikrotik/sync/report.blade.php ENDPATH**/ ?>