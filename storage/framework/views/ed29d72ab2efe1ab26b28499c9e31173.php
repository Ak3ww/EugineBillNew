<?php $__env->startSection('title', 'Network Surveillance: IP Monitor'); ?>
<?php $__env->startSection('page-title', 'IP Static & Latency Telemetry'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Network Intelligence Hub</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Net<br><span class="text-brand-indigo">Surveillance</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Real-time IP Static Monitoring & Heartbeat Telemetry
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button onclick="pingAll()" class="px-8 py-5 bg-success-emerald text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-success transition-all active:scale-95 flex items-center gap-3 italic">
                <i data-lucide="zap" class="w-5 h-5"></i> MESH_PING_ALL
            </button>
            <form action="<?php echo e(route('admin.ip-monitor.import-customers')); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-8 py-5 bg-white border border-slate-200 text-saas-text-muted rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:text-brand-indigo hover:border-brand-indigo/30 transition-all flex items-center gap-3 shadow-sm italic">
                    <i data-lucide="download" class="w-5 h-5"></i> IMPORT_ASSETS
                </button>
            </form>
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.ip-monitor.create'),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.ip-monitor.create')),'variant' => 'brand','size' => 'lg','class' => 'px-10 py-5 shadow-layered-indigo']); ?>
                <i data-lucide="plus-circle" class="w-5 h-5 mr-3" style="stroke-width: 2"></i>
                PROVISION_IP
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

    <!-- Telemetry Insights (The Matrix) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-7 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-7 group']); ?>
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-brand-indigo group-hover:text-white group-hover:border-brand-indigo transition-all shadow-inner">
                    <i data-lucide="network" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Global Nodes</p>
                    <p class="text-4xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none"><?php echo e($stats['total']); ?></p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-7 group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-7 group']); ?>
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Active Protocols</p>
                    <p class="text-4xl font-geist font-black text-brand-indigo italic tracking-tighter tabular-nums leading-none"><?php echo e($stats['active']); ?></p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-7 group border-success-emerald/20 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-7 group border-success-emerald/20 shadow-sm/soft']); ?>
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-12 h-12 bg-success-emerald/5 border border-success-emerald/10 rounded-2xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="arrow-up-circle" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Online Pulse</p>
                    <p class="text-4xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums leading-none"><?php echo e($stats['up']); ?></p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'py-7 group border-danger-rose/20 shadow-sm/soft']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-7 group border-danger-rose/20 shadow-sm/soft']); ?>
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-12 h-12 bg-danger-rose/5 border border-danger-rose/10 rounded-2xl flex items-center justify-center text-danger-rose group-hover:animate-pulse">
                    <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Critical Outage</p>
                    <p class="text-4xl font-geist font-black text-danger-rose italic tracking-tighter tabular-nums leading-none"><?php echo e($stats['down']); ?></p>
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
    </div>

    <!-- Search & Command Matrix -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-2']); ?>
        <form action="" method="GET" class="flex flex-col lg:flex-row gap-6">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                    <i data-lucide="search" class="w-5 h-5" style="stroke-width: 2"></i>
                </div>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                    class="w-full pl-16 pr-8 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[13px] font-geist font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-sm/soft"
                    placeholder="Search by IP, UID, or Node Name...">
            </div>
            
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <select name="per_page" onchange="this.form.submit()" class="appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer shadow-sm/soft italic">
                        <option value="20" <?php echo e($perPage == 20 ? 'selected' : ''); ?>>20 NODES</option>
                        <option value="50" <?php echo e($perPage == 50 ? 'selected' : ''); ?>>50 NODES</option>
                        <option value="100" <?php echo e($perPage == 100 ? 'selected' : ''); ?>>100 NODES</option>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                </div>

                <button type="submit" class="px-10 py-5 bg-brand-indigo text-white rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:shadow-layered-indigo transition-all active:scale-95 italic">
                    EXECUTE_QUERY
                </button>
                <a href="<?php echo e(route('admin.ip-monitor.index')); ?>" class="px-8 py-5 bg-white border border-slate-200 text-saas-text-muted rounded-[2rem] text-[10px] font-outfit font-black uppercase tracking-widest hover:text-brand-indigo hover:border-brand-indigo/30 transition-all flex items-center gap-3 shadow-sm italic">
                    RESET
                </a>
            </div>
        </form>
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

    <!-- Surveillance Table -->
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
            <thead class="bg-slate-50/50 border-y border-slate-200/60 sticky top-0 z-10 backdrop-blur-md">
                <tr>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Signal</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">IP Segment</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Identity Node</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Telemetry Pulse</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Link Age</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Relay</th>
                    <th class="px-10 py-5 text-[9px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic text-right">Ops</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                <?php $__empty_1 = true; $__currentLoopData = $monitors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50/50 transition-all duration-300" id="monitor-<?php echo e($monitor->id); ?>">
                    <td class="px-10 py-7">
                        <button onclick="pingMonitor('<?php echo e($monitor->id); ?>', '<?php echo e($monitor->ip_address); ?>')" class="w-11 h-11 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-300 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm active:scale-90 group/ping">
                            <i data-lucide="radio" class="w-5 h-5 group-hover/ping:animate-pulse"></i>
                        </button>
                    </td>
                    <td class="px-10 py-7">
                        <div class="inline-flex items-center px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-lg group-hover:border-brand-indigo/20 transition-all">
                            <span class="text-[13px] font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums"><?php echo e($monitor->ip_address); ?></span>
                        </div>
                    </td>
                    <td class="px-10 py-7">
                        <div class="flex flex-col gap-1">
                            <?php if($monitor->customer): ?>
                            <a href="<?php echo e(route('admin.customers.show', $monitor->customer)); ?>" class="text-[14px] font-outfit font-black text-saas-text-heading hover:text-brand-indigo transition-colors uppercase italic tracking-tight"><?php echo e(Str::limit($monitor->customer->name, 20)); ?></a>
                            <span class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic tracking-widest"><?php echo e($monitor->name); ?></span>
                            <?php else: ?>
                            <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tight"><?php echo e($monitor->name); ?></span>
                            <span class="text-[8px] font-outfit font-black text-danger-rose uppercase tracking-[0.2em] italic">GHOST_ASSET</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-10 py-7" id="latency-<?php echo e($monitor->id); ?>">
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-1.5 rounded-full bg-slate-200"></div>
                            <span class="text-[10px] font-outfit font-extrabold text-slate-300 uppercase tracking-widest italic leading-none">LISTENING...</span>
                        </div>
                    </td>
                    <td class="px-10 py-7">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-geist font-bold text-saas-text-muted tabular-nums italic"><?php echo e($monitor->uptime); ?></span>
                            <span class="text-[8px] font-outfit font-bold text-slate-300 uppercase tracking-widest leading-none"><?php echo e($monitor->acctstarttime); ?></span>
                        </div>
                    </td>
                    <td class="px-10 py-7">
                        <span class="text-[10px] font-geist font-black text-slate-400 tabular-nums italic opacity-60"><?php echo e($monitor->nasipaddress); ?></span>
                    </td>
                    <td class="px-10 py-7 text-right">
                        <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all translate-x-4 group-hover:translate-x-0">
                            <button onclick="copyToClipboard('<?php echo e($monitor->ip_address); ?>')" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="REPLICATE_IP">
                                <i data-lucide="copy" class="w-4.5 h-4.5"></i>
                            </button>
                            <a href="<?php echo e(route('admin.ip-monitor.show', $monitor)); ?>" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-success-emerald hover:border-success-emerald/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="EXPLORE_NODE">
                                <i data-lucide="eye" class="w-4.5 h-4.5"></i>
                            </a>
                            <a href="<?php echo e(route('admin.ip-monitor.edit', $monitor)); ?>" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="RECONFIGURE">
                                <i data-lucide="edit-3" class="w-4.5 h-4.5"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-10 py-40 text-center grayscale opacity-60">
                        <div class="w-24 h-24 bg-slate-50 border border-slate-100 rounded-[3rem] flex items-center justify-center mx-auto mb-8 shadow-inner/soft">
                            <i data-lucide="network" class="w-12 h-12 text-slate-200"></i>
                        </div>
                        <h5 class="text-[14px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic leading-none">Vacuum Detected</h5>
                        <p class="text-[11px] font-outfit font-bold text-saas-text-muted mt-4 italic">Surveillance matrix is currently devoid of monitored nodes.</p>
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

        <?php if($paginator->hasPages()): ?>
        <div class="p-10 border-t border-slate-100 bg-slate-50/30">
            <?php echo e($monitors->withQueryString()->links('vendor.pagination.enterprise')); ?>

        </div>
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

    <!-- Incident Repository -->
    <?php if($recentAlerts->count() > 0): ?>
    <div class="space-y-6">
        <div class="flex items-center justify-between px-2">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-danger-rose/5 border border-danger-rose/10 rounded-xl flex items-center justify-center text-danger-rose shadow-sm">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                </div>
                <h3 class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">Incident Protocol Log</h3>
            </div>
            <a href="<?php echo e(route('admin.ip-monitor.alerts')); ?>" class="text-[10px] font-outfit font-black text-brand-indigo uppercase tracking-[0.2em] italic hover:opacity-70 transition-opacity">FULL_ARCHIVE_EXPLORER →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php $__currentLoopData = $recentAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 p-6 hover:border-danger-rose/20 hover:shadow-layered transition-all group overflow-hidden relative']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 p-6 hover:border-danger-rose/20 hover:shadow-layered transition-all group overflow-hidden relative']); ?>
                <div class="absolute -right-4 -bottom-4 opacity-[0.03] group-hover:opacity-[0.07] transition-opacity">
                    <i data-lucide="alert-octagon" class="w-24 h-24 text-danger-rose"></i>
                </div>
                
                <div class="flex items-start gap-5 relative z-10">
                    <div class="w-12 h-12 bg-danger-rose/5 rounded-2xl flex items-center justify-center text-danger-rose border border-danger-rose/10 shrink-0">
                        <i data-lucide="alert-circle" class="w-6 h-6"></i>
                    </div>
                    <div class="space-y-3 flex-1">
                        <div class="space-y-1">
                            <h4 class="text-[13px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight leading-none"><?php echo e($alert->title); ?></h4>
                            <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase italic opacity-60 leading-none"><?php echo e($alert->created_at->diffForHumans()); ?></p>
                        </div>
                        
                        <?php if(!$alert->is_read): ?>
                        <form action="<?php echo e(route('admin.ip-monitor.alert.read', $alert)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-widest italic hover:underline">ACKNOWLEDGE_PULSE →</button>
                        </form>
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function pingMonitor(id, ip) {
    const latencyTd = document.getElementById('latency-' + id);
    
    latencyTd.innerHTML = `
        <div class="flex items-center gap-3">
            <div class="w-1.5 h-1.5 rounded-full bg-brand-indigo animate-ping"></div>
            <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-widest italic">PROBING...</span>
        </div>
    `;
    
    fetch(`<?php echo e(route('admin.ip-monitor.ping')); ?>`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ ip: ip })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.result.status === 'up') {
            latencyTd.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="w-2.5 h-2.5 bg-success-emerald rounded-full shadow-[0_0_10px_rgba(16,185,129,0.3)]"></div>
                    <span class="text-[10px] font-geist font-black text-success-emerald italic uppercase tracking-tighter">UP</span>
                    <span class="text-[10px] font-geist font-black text-saas-text-heading tabular-nums ml-2">${data.result.latency_ms} <small class="text-[8px] opacity-60 font-bold">MS</small></span>
                </div>
            `;
        } else {
            latencyTd.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="w-2.5 h-2.5 bg-danger-rose rounded-full animate-pulse shadow-[0_0_10px_rgba(244,63,94,0.3)]"></div>
                    <span class="text-[10px] font-geist font-black text-danger-rose italic uppercase tracking-tighter tracking-widest">DETACHED</span>
                </div>
            `;
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    })
    .catch(() => {
        latencyTd.innerHTML = `<span class="text-danger-rose text-[8px] font-black uppercase tracking-widest italic">IO_ERROR</span>`;
    });
}

function pingAll() {
    if (!confirm('INITIATE GLOBAL MESH PROBE?')) return;
    
    fetch('<?php echo e(route("admin.ip-monitor.ping-all")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: `Surveillance Hub: Checked ${data.checked} nodes.`, type: 'success' }
        }));
        setTimeout(() => location.reload(), 2000);
    })
    .catch(() => {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: 'Mesh Probe Failure. Check core link.', type: 'danger' }
        }));
    });
}

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/ip-monitor/index.blade.php ENDPATH**/ ?>