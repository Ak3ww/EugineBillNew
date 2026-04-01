<?php $__env->startSection('title', 'Agent Intelligence: ' . $agent->name); ?>
<?php $__env->startSection('page-title', 'Growth Performance & Liquidity Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24" x-data="{ topupModal: false }">
    <!-- Premium Header Strategy -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden relative']); ?>
        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent"></div>
        
        <div class="flex flex-col md:flex-row items-center gap-10 p-2">
            <!-- Agent Identity Pulse -->
            <div class="relative shrink-0 group">
                <div class="w-32 h-32 bg-slate-50 border border-slate-200 rounded-[2.5rem] flex items-center justify-center text-slate-400 shadow-inner group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo transition-all duration-500">
                    <span class="text-4xl font-outfit font-black italic"><?php echo e(strtoupper(substr($agent->name, 0, 1))); ?></span>
                </div>
                <div class="absolute -bottom-2 -right-2 px-4 py-1.5 <?php echo e($agent->status === 'active' ? 'bg-success-emerald' : 'bg-danger-rose'); ?> text-white text-[9px] font-outfit font-extrabold uppercase tracking-widest rounded-xl shadow-layered italic animate-in zoom-in duration-300">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-white mr-1.5 animate-pulse"></span>
                    <?php echo e(strtoupper($agent->status)); ?>

                </div>
            </div>

            <!-- Hub Metadata -->
            <div class="flex-1 space-y-4">
                <div class="flex flex-wrap items-center gap-4">
                    <h1 class="text-4xl md:text-5xl font-outfit font-black text-saas-text-heading tracking-tight uppercase leading-none italic"><?php echo e($agent->name); ?></h1>
                </div>
                
                <div class="flex flex-wrap items-center gap-x-8 gap-y-3">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="w-4 h-4 text-slate-400" style="stroke-width: 2"></i>
                        <span class="text-[11px] font-geist font-bold text-saas-text-muted italic leading-none tabular-nums"><?php echo e($agent->phone ?? '- SILENCED -'); ?></span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400" style="stroke-width: 2"></i>
                        <span class="text-[11px] font-outfit font-bold text-saas-text-muted italic leading-none"><?php echo e($agent->email ?? 'NO_COMM_CHANNEL'); ?></span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-slate-400" style="stroke-width: 2"></i>
                        <span class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-tight italic leading-none"><?php echo e($agent->address ?? 'LOCATION_NULL'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Operations Center -->
            <div class="flex items-center gap-4 shrink-0">
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.agents.edit', $agent),'variant' => 'secondary','size' => 'lg','class' => 'bg-white border-slate-200 text-saas-text-muted hover:border-warning-amber/30 hover:text-warning-amber shadow-sm italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.agents.edit', $agent)),'variant' => 'secondary','size' => 'lg','class' => 'bg-white border-slate-200 text-saas-text-muted hover:border-warning-amber/30 hover:text-warning-amber shadow-sm italic']); ?>
                    <i data-lucide="edit-3" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> CALIBRATE AGENT
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f)): ?>
<?php $attributes = $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f; ?>
<?php unset($__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f)): ?>
<?php $component = $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f; ?>
<?php unset($__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f); ?>
<?php endif; ?>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $attributes = $__attributesOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__attributesOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $component = $__componentOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__componentOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Growth Intelligence (Left) -->
        <div class="lg:col-span-8 space-y-10">
            <!-- Liquidity Analytics Dashboard -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                 <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-brand-indigo text-white shadow-layered-indigo overflow-hidden relative p-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-brand-indigo text-white shadow-layered-indigo overflow-hidden relative p-8']); ?>
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 blur-2xl rounded-full"></div>
                    <div class="relative space-y-6">
                        <p class="text-[10px] font-outfit font-extrabold text-white/60 uppercase tracking-[0.2em] italic leading-none">Net Node Liquidity</p>
                        <h2 class="text-4xl font-geist font-black italic tabular-nums">Rp <?php echo e(number_format($agent->balance ?? 0, 0, ',', '.')); ?></h2>
                        <div class="pt-6 border-t border-white/10">
                            <button @click="topupModal = true" class="w-full py-4 bg-white text-brand-indigo rounded-2xl text-[10px] font-outfit font-black uppercase tracking-widest italic shadow-layered hover:scale-105 active:scale-95 transition-all flex items-center justify-center gap-2">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i> INJECT LIQUIDITY
                            </button>
                        </div>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $attributes = $__attributesOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__attributesOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $component = $__componentOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__componentOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-8 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-8 group']); ?>
                    <div class="flex justify-between items-start">
                        <div class="space-y-1">
                            <p class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-[0.2em] italic leading-none">Total Sales Velocity</p>
                            <h3 class="text-4xl font-geist font-black text-saas-text-heading italic tabular-nums">0</h3>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-success-emerald/5 border border-success-emerald/10 flex items-center justify-center text-success-emerald group-hover:-translate-y-1 transition-all">
                            <i data-lucide="trending-up" class="w-6 h-6"></i>
                        </div>
                    </div>
                    <div class="mt-8 flex items-center gap-2">
                        <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-success-emerald transition-all duration-1000" style="width: 0%"></div>
                        </div>
                        <span class="text-[9px] font-geist font-black text-success-emerald italic">0%</span>
                    </div>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $attributes = $__attributesOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__attributesOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $component = $__componentOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__componentOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
            </div>

            <!-- Transaction Interaction Matrix -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered overflow-hidden p-0']); ?>
                <div class="p-8 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic flex items-center gap-2">
                        <i data-lucide="history" class="w-4 h-4 text-brand-indigo"></i> Transaction Flux Log
                    </h3>
                    <div class="px-3 py-1 bg-slate-50 border border-slate-200 rounded-xl text-[9px] font-outfit font-black text-slate-400 uppercase tracking-widest italic tabular-nums">
                        LAST 50 EVENTS
                    </div>
                </div>
                
                <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <thead class="bg-slate-50/50 border-y border-slate-200/60 text-left">
                        <tr>
                            <th class="px-8 py-4 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic">Temporal Stamp</th>
                            <th class="px-8 py-4 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic">Flux Type</th>
                            <th class="px-8 py-4 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic">Magnitude</th>
                            <th class="px-8 py-4 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest italic">Interaction Log</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $agent->transactions ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="group hover:bg-slate-50 transition-colors">
                            <td class="px-8 py-5 text-[11px] font-geist font-bold text-slate-400 italic tabular-nums">
                                <?php echo e($transaction->created_at->format('d/m/Y | H:i')); ?>

                            </td>
                            <td class="px-8 py-5">
                                <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $transaction->type === 'credit' ? 'success' : 'danger','size' => 'xs','class' => 'italic font-extrabold uppercase py-0 leading-none']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($transaction->type === 'credit' ? 'success' : 'danger'),'size' => 'xs','class' => 'italic font-extrabold uppercase py-0 leading-none']); ?>
                                    <?php echo e($transaction->type); ?>

                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-[13px] font-geist font-black <?php echo e($transaction->type === 'credit' ? 'text-success-emerald' : 'text-danger-rose'); ?> tabular-nums italic">
                                    <?php echo e($transaction->type === 'credit' ? '+' : '-'); ?>Rp <?php echo e(number_format($transaction->amount, 0, ',', '.')); ?>

                                </span>
                            </td>
                            <td class="px-8 py-5 text-[11px] font-outfit font-bold text-saas-text-muted italic opacity-80 decoration-slate-200 group-hover:text-saas-text-heading transition-colors">
                                <?php echo e($transaction->description ?? '- NULL_ENTRY -'); ?>

                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-4 grayscale opacity-40">
                                    <i data-lucide="bar-chart-3" class="w-8 h-8 text-slate-300"></i>
                                </div>
                                <p class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-widest italic leading-none">No Transaction Flux Detected</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $attributes = $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0)): ?>
<?php $component = $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0; ?>
<?php unset($__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0); ?>
<?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $attributes = $__attributesOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__attributesOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $component = $__componentOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__componentOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
        </div>

        <!-- Agent Context (Right) -->
        <div class="lg:col-span-4 space-y-10">
            <!-- Strategic Metadata -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-8']); ?>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                    <i data-lucide="component" class="w-4 h-4 text-brand-indigo"></i> Strategic Parameters
                </h3>
                
                <div class="space-y-6">
                    <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                        <span class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Commission Level</span>
                        <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => 'brand','size' => 'sm','class' => 'italic font-extrabold px-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'brand','size' => 'sm','class' => 'italic font-extrabold px-6']); ?>STANDARD_AGENT <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $attributes = $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b)): ?>
<?php $component = $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b; ?>
<?php unset($__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b); ?>
<?php endif; ?>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-[10px] font-outfit font-bold text-slate-400 uppercase italic px-1">
                            <span>Enlistment Epoch</span>
                            <span class="text-saas-text-heading font-black tabular-nums"><?php echo e($agent->created_at->format('d/m/Y')); ?></span>
                        </div>
                        <div class="flex justify-between items-center text-[10px] font-outfit font-bold text-slate-400 uppercase italic px-1">
                            <span>Verification Hash</span>
                            <span class="text-slate-300 font-geist">AX-<?php echo e(substr(md5($agent->id), 0, 8)); ?></span>
                        </div>
                    </div>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $attributes = $__attributesOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__attributesOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $component = $__componentOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__componentOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>

            <!-- Quick Action Command -->
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-8 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-8 relative overflow-hidden group']); ?>
                <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-brand-indigo/[0.03] rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 relative">Command Protocol</h3>
                
                <div class="space-y-4 relative">
                    <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $agent->phone)); ?>" target="_blank" class="flex items-center justify-center gap-3 w-full py-4 bg-slate-50 border border-slate-100 text-saas-text-muted rounded-2xl text-[9px] font-outfit font-black uppercase tracking-widest italic hover:bg-success-emerald hover:text-white hover:border-success-emerald transition-all">
                        INITIATE COMMS HUB <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $attributes = $__attributesOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__attributesOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8f189cc4b470011763d27e1a36454c3)): ?>
<?php $component = $__componentOriginala8f189cc4b470011763d27e1a36454c3; ?>
<?php unset($__componentOriginala8f189cc4b470011763d27e1a36454c3); ?>
<?php endif; ?>
        </div>
    </div>

    <!-- Liquidity Injection Protocol (Modal) -->
    <div x-show="topupModal" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display: none;">
        <div class="bg-white rounded-[2.5rem] shadow-layered w-full max-w-lg overflow-hidden relative shadow-[0_30px_100px_rgba(0,0,0,0.3)]">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-success-emerald via-success-emerald/30 to-transparent"></div>
            
            <form action="<?php echo e(route('admin.agents.topup', $agent)); ?>" method="POST" class="p-10 space-y-8">
                <?php echo csrf_field(); ?>
                <div class="space-y-4">
                    <h3 class="text-2xl font-outfit font-black text-saas-text-heading uppercase italic leading-none">Liquidity<br><span class="text-success-emerald">Injection</span></h3>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted uppercase tracking-widest italic leading-relaxed">Adjusting account balance for agent node: <span class="text-saas-text-heading"><?php echo e($agent->name); ?></span></p>
                </div>

                <div class="space-y-8">
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Injection Magnitude (Amount)','name' => 'amount']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Injection Magnitude (Amount)','name' => 'amount']); ?>
                        <div class="relative group">
                             <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-success-emerald transition-colors italic font-black text-[13px]">Rp</div>
                             <input type="number" name="amount" required placeholder="100000" class="w-full pl-14 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-2xl text-[16px] font-geist font-black text-saas-text-heading focus:ring-4 focus:ring-success-emerald/10 focus:border-success-emerald outline-none transition-all shadow-inner tabular-nums italic">
                        </div>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Interaction Log (Description)','name' => 'description']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Interaction Log (Description)','name' => 'description']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'description','placeholder' => 'e.g. BALANCE_RECONCILIATION_BETA_NODE','class' => 'font-bold italic uppercase tracking-tight']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'description','placeholder' => 'e.g. BALANCE_RECONCILIATION_BETA_NODE','class' => 'font-bold italic uppercase tracking-tight']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $attributes = $__attributesOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__attributesOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal945b594ada8772decca2dba05a7d1c4c)): ?>
<?php $component = $__componentOriginal945b594ada8772decca2dba05a7d1c4c; ?>
<?php unset($__componentOriginal945b594ada8772decca2dba05a7d1c4c); ?>
<?php endif; ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $attributes = $__attributesOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__attributesOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale5826d0e058b38c314f227ec61638cb6)): ?>
<?php $component = $__componentOriginale5826d0e058b38c314f227ec61638cb6; ?>
<?php unset($__componentOriginale5826d0e058b38c314f227ec61638cb6); ?>
<?php endif; ?>
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <button type="button" @click="topupModal = false" class="flex-1 py-4 bg-slate-50 border border-slate-200 text-saas-text-muted rounded-2xl text-[10px] font-outfit font-black uppercase tracking-widest italic hover:bg-slate-100 transition-all">ABORT_PROTOCOL</button>
                    <button type="submit" class="flex-1 py-4 bg-success-emerald text-white rounded-2xl text-[10px] font-outfit font-black uppercase tracking-widest italic shadow-layered-emerald hover:scale-105 active:scale-95 transition-all">EXECUTE_INJECTION</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/agents/show.blade.php ENDPATH**/ ?>