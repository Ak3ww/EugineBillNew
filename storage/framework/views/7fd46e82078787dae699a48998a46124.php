<?php $__env->startSection('title', 'Subscribers'); ?>
<?php $__env->startSection('page-title-prefix', 'Subscriber'); ?>
<?php $__env->startSection('page-title-suffix', 'Management'); ?>
<?php $__env->startSection('full-height', true); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none"><?php echo e(__('messages.active')); ?>:</span>
            <span class="text-[11px] font-geist-mono font-bold text-blue-600 leading-none"><?php echo e($stats['active']); ?></span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-danger-rose shadow-[0_0_8px_rgba(244,63,94,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none"><?php echo e(__('messages.suspended')); ?>:</span>
            <span class="text-[11px] font-geist-mono font-bold text-danger-rose leading-none"><?php echo e($stats['suspended']); ?></span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none"><?php echo e(__('messages.inactive')); ?>:</span>
            <span class="text-[11px] font-geist-mono font-bold text-slate-600 leading-none"><?php echo e($stats['inactive']); ?></span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => 'admin.customers.create','variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6 h-9']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => 'admin.customers.create','variant' => 'primary','size' => 'sm','class' => 'shadow-glow-indigo px-6 h-9']); ?>
        <i data-lucide="user-plus" class="w-3.5 h-3.5 mr-2"></i> <?php echo e(__('messages.provision_node')); ?>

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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- 1. Single-Row High-Density Filter Bar -->
<div class="px-8 py-3 bg-white/40 border-b border-slate-200 backdrop-blur-md z-12">
    <form method="GET" action="<?php echo e(route('admin.customers.index')); ?>" id="filterForm" class="flex items-center gap-3">
        <div class="flex-1 min-w-[300px] relative group">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-blue-600 transition-all"></i>
            <input type="text" name="search" id="searchInput" value="<?php echo e(request('search')); ?>" 
                   placeholder="<?php echo e(__('messages.search_subscribers')); ?>" 
                   class="w-full bg-slate-100/60 border border-slate-200/80 rounded-xl pl-10 pr-16 py-2.5 text-[12px] font-geist font-bold text-saas-text-heading placeholder-slate-400 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/5 transition-all outline-none">
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[9px] font-black text-slate-300 font-headings uppercase tracking-tighter opacity-0 group-focus-within:opacity-100 transition-all">ENTER ↵</span>
        </div>

        <div class="relative w-40">
            <select name="status" onchange="submitFilter()" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-xl px-4 py-2.5 text-[11px] font-headings font-black text-saas-text-heading focus:bg-white focus:border-blue-600 transition-all outline-none appearance-none cursor-pointer uppercase tracking-tighter">
                <option value=""><?php echo e(__('messages.all_status')); ?></option>
                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>><?php echo e(__('messages.online_prime')); ?></option>
                <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>><?php echo e(__('messages.offline_idle')); ?></option>
                <option value="suspended" <?php echo e(request('status') == 'suspended' ? 'selected' : ''); ?>><?php echo e(__('messages.suspended')); ?></option>
            </select>
            <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"></i>
        </div>

        <div class="relative w-32">
            <select name="per_page" onchange="submitFilter()" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-xl px-4 py-2.5 text-[11px] font-headings font-black text-blue-600 focus:bg-white focus:border-blue-600 transition-all outline-none appearance-none cursor-pointer uppercase tracking-tighter font-geist-mono">
                <?php $__currentLoopData = [20, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($size); ?>" <?php echo e(request('per_page', 20) == $size ? 'selected' : ''); ?>><?php echo e($size); ?> <?php echo e(__('messages.rows')); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <i data-lucide="layers" class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-blue-600/40 pointer-events-none"></i>
        </div>

        <a href="<?php echo e(route('admin.customers.index')); ?>" class="h-10 px-4 text-slate-400 hover:text-danger-rose bg-white border border-slate-200 rounded-xl flex items-center justify-center transition-all hover:bg-danger-rose/5" title="<?php echo e(__('messages.reset_grid_data')); ?>">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
        </a>
        
        <input type="hidden" name="sort" value="<?php echo e(request('sort')); ?>">
        <input type="hidden" name="direction" value="<?php echo e(request('direction')); ?>">
    </form>
</div>

<!-- 2. Technical Data Grid -->
<div class="flex-1 overflow-hidden flex flex-col px-8 pb-4 pt-4 min-h-0 relative" id="tableContainer">
    <div id="tableOverlay" class="absolute inset-0 bg-white/60 backdrop-blur-[2px] z-40 flex items-center justify-center hidden">
        <div class="w-12 h-12 border-[4px] border-brand-indigo/10 border-t-brand-indigo rounded-full animate-spin"></div>
    </div>

    <div id="gridWrapper" class="flex-1 flex flex-col overflow-hidden">
        <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['headers' => [
                'name' => __('messages.subscriber_identity'),
                'username' => __('messages.credential_id') . ' / ODP',
                'package_id' => __('messages.subscriber_service'),
                'status' => __('messages.subscriber_status'),
                'join_date' => __('messages.subscriber_join'),
                ['label' => __('messages.actions'), 'align' => 'right']
            ],'density' => 'compact','sticky' => 'true']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                'name' => __('messages.subscriber_identity'),
                'username' => __('messages.credential_id') . ' / ODP',
                'package_id' => __('messages.subscriber_service'),
                'status' => __('messages.subscriber_status'),
                'join_date' => __('messages.subscriber_join'),
                ['label' => __('messages.actions'), 'align' => 'right']
            ]),'density' => 'compact','sticky' => 'true']); ?>
            <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50 transition-all duration-200 border-b border-slate-200/80 last:border-0 cursor-pointer" onclick="window.location='<?php echo e(route('admin.customers.show', $customer)); ?>'">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-4">
                            <div class="shrink-0 relative">
                                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-200 overflow-hidden group-hover:border-brand-indigo transition-all shadow-sm">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($customer->name)); ?>&background=f1f5f9&color=4f46e5&size=100&bold=true" class="w-full h-full object-cover rounded-lg">
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-<?php echo e($customer->status === 'active' ? 'emerald' : 'slate'); ?>-500 border-2 border-white rounded-full"></div>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[12px] font-headings font-black text-saas-text-heading leading-tight uppercase truncate group-hover:text-brand-indigo transition-colors"><?php echo e($customer->name); ?></p>
                                <p class="text-[10px] font-geist-mono font-bold text-slate-500 tracking-tighter uppercase leading-none mt-1"><?php echo e($customer->phone); ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-geist-mono font-bold text-saas-text-heading group-hover:text-brand-indigo transition-colors tracking-tighter uppercase leading-none"><?php echo e($customer->username ?? 'UNSET'); ?></span>
                            <?php if($customer->cableRoutes && $customer->cableRoutes->isNotEmpty()): ?>
                                <?php $route = $customer->cableRoutes->first(); ?>
                                <span class="text-[9px] font-geist-mono font-bold text-brand-indigo/60 uppercase tracking-widest leading-none mt-1">
                                    <?php echo e($route->odp->code ?? 'N/A'); ?> / P<?php echo e($route->port_number); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-[9px] font-geist-mono font-bold text-slate-300 uppercase tracking-widest leading-none mt-1">No Route</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-headings font-black text-saas-text-heading tracking-tight uppercase leading-none"><?php echo e($customer->package->name ?? 'No Plan'); ?></span>
                            <span class="text-[10px] font-geist-mono font-bold text-slate-500 uppercase leading-none mt-1"><?php echo e($customer->package->speed_limit ?? '---'); ?></span>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            <?php if (isset($component)) { $__componentOriginalf8e511c7c8bc6b569b9f30d608ee255b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8e511c7c8bc6b569b9f30d608ee255b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.badge','data' => ['variant' => $customer->status === 'active' ? 'success' : ($customer->status === 'suspended' ? 'danger' : 'secondary'),'size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2.5 py-1 border-slate-200']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($customer->status === 'active' ? 'success' : ($customer->status === 'suspended' ? 'danger' : 'secondary')),'size' => 'sm','class' => 'font-black uppercase tracking-widest text-[9px] px-2.5 py-1 border-slate-200']); ?>
                                <?php echo e(__('messages.stat_' . $customer->status)); ?>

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
                            <?php if($customer->username): ?>
                            <button onclick="event.stopPropagation(); openWanModal('<?php echo e($customer->id); ?>', '<?php echo e(addslashes($customer->name)); ?>', '<?php echo e($customer->username); ?>')" 
                                    class="p-1.5 bg-brand-indigo/5 hover:bg-brand-indigo/10 text-brand-indigo rounded-lg border border-brand-indigo/20 transition-all group/wan relative"
                                    title="<?php echo e(__('messages.modal_wan_title')); ?>">
                                <i data-lucide="router" class="w-3.5 h-3.5 animate-pulse pointer-events-none"></i>
                                <span class="absolute -top-1 -right-1 w-2 h-2 bg-brand-indigo rounded-full animate-ping opacity-75 pointer-events-none"></span>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                         <span class="text-[11px] font-geist-mono font-bold text-slate-600 leading-none">
                            <?php echo e($customer->join_date ? $customer->join_date->format('d/m/Y') : '---'); ?>

                        </span>
                    </td>
                    <td class="px-6 py-3 text-right pr-6">
                        <div class="flex items-center justify-end gap-2" onclick="event.stopPropagation()">
                            <button onclick="event.stopPropagation(); showSecret('<?php echo e(addslashes($customer->name)); ?>', '<?php echo e($customer->username); ?>', '<?php echo e($customer->portal_pin); ?>', '<?php echo e($customer->pppoe_username); ?>', '<?php echo e($customer->pppoe_password); ?>')" 
                                    class="w-8 h-8 bg-white hover:bg-slate-900 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-slate-900 shadow-sm"
                                    title="<?php echo e(__('messages.modal_vault_title')); ?>">
                                <i data-lucide="key-round" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </button>
                            <button onclick="event.stopPropagation(); window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Syncing Data...', type: 'info' } }));" 
                                    class="w-8 h-8 bg-white hover:bg-blue-600 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-blue-600 shadow-sm"
                                    title="<?php echo e(__('messages.nav_integrations')); ?>">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </button>
                            <a href="<?php echo e(route('admin.customers.edit', $customer)); ?>" onclick="event.stopPropagation()" class="w-8 h-8 bg-white hover:bg-brand-indigo text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-brand-indigo shadow-sm"
                               title="<?php echo e(__('messages.edit')); ?>">
                                <i data-lucide="user-cog" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </a>
                            <a href="<?php echo e(route('admin.customers.show', $customer)); ?>" onclick="event.stopPropagation()" class="w-8 h-8 bg-white hover:bg-success-emerald text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-success-emerald shadow-sm"
                               title="<?php echo e(__('messages.subscriber_identity')); ?>">
                                <i data-lucide="activity" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-10 py-32 text-center bg-white">
                        <div class="w-20 h-20 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="users-2" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h3 class="text-sm font-headings font-black text-slate-600 uppercase tracking-widest">No subscribers found.</h3>
                    </td>
                </tr>
            <?php endif; ?>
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

        <!-- 3. Global Pagination Hub -->
        <div class="mt-4 px-4 shrink-0 pb-8 h-12" id="paginationWrapper">
            <?php echo e($customers->appends(request()->query())->links()); ?>

        </div>
    </div>
</div>

<?php $__env->startPush('modals'); ?>
<!-- 1. Vault Gateway (Unified) -->
<?php if (isset($component)) { $__componentOriginalfd966394c547f1139e07a9feff4c07c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd966394c547f1139e07a9feff4c07c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.tactical-modal','data' => ['id' => 'secret-modal','title' => ''.e(__('messages.modal_vault_title')).'','icon' => 'key-round']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.tactical-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'secret-modal','title' => ''.e(__('messages.modal_vault_title')).'','icon' => 'key-round']); ?>
     <?php $__env->slot('header', null, []); ?> 
        <p id="secretCustName" class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest truncate px-4"></p>
     <?php $__env->endSlot(); ?>

    <div class="bg-slate-50 rounded-3xl border border-slate-100 p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <!-- Unified ID -->
            <div class="group/key cursor-pointer" @click="copyToClipboard(document.getElementById('secretUid').innerText, 'Unified ID')">
                <span class="text-[8px] font-headings font-black text-slate-600 uppercase tracking-[0.2em] block mb-2 px-1">Unified ID (UID)</span>
                <div class="flex items-center justify-between bg-white rounded-xl px-4 py-3 group-hover/key:border-brand-indigo/30 border border-slate-200/60 transition-all shadow-sm">
                    <span id="secretUid" class="text-sm font-geist-mono font-bold text-saas-text-heading uppercase"></span>
                    <i data-lucide="fingerprint" class="w-3.5 h-3.5 text-slate-400 group-hover/key:text-brand-indigo"></i>
                </div>
            </div>
            <!-- Portal Password -->
            <div class="group/pass cursor-pointer" @click="copyToClipboard(document.getElementById('secretPortalPass').innerText, 'Portal Password')">
                <span class="text-[8px] font-headings font-black text-slate-600 uppercase tracking-[0.2em] block mb-2 px-1">Portal Password</span>
                <div class="flex items-center justify-between bg-white rounded-xl px-4 py-3 group-hover/pass:border-brand-indigo/30 border border-slate-200/60 transition-all shadow-sm">
                    <span id="secretPortalPass" class="text-sm font-geist-mono font-bold text-brand-indigo lowercase"></span>
                    <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-400 group-hover/pass:text-brand-indigo transition-colors"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <!-- PPPoE ID -->
            <div class="group/pppoe-id cursor-pointer" @click="copyToClipboard(document.getElementById('secretPppoeId').innerText, 'PPPoE ID')">
                <span class="text-[8px] font-headings font-black text-slate-600 uppercase tracking-[0.2em] block mb-2 px-1">PPPoE ID</span>
                <div class="flex items-center justify-between bg-white rounded-xl px-4 py-3 group-hover/pppoe-id:border-brand-indigo/30 border border-slate-200/60 transition-all shadow-sm">
                    <span id="secretPppoeId" class="text-sm font-geist-mono font-bold text-saas-text-heading"></span>
                    <i data-lucide="user" class="w-3.5 h-3.5 text-slate-400 group-hover/pppoe-id:text-brand-indigo transition-colors"></i>
                </div>
            </div>
            <!-- PPPoE Password -->
            <div class="group/pppoe-pass cursor-pointer" @click="copyToClipboard(document.getElementById('secretPppoePass').innerText, 'PPPoE Password')">
                <span class="text-[8px] font-headings font-black text-slate-600 uppercase tracking-[0.2em] block mb-2 px-1">PPPoE Password</span>
                <div class="flex items-center justify-between bg-white rounded-xl px-4 py-3 group-hover/pppoe-pass:border-brand-indigo/30 border border-slate-200/60 transition-all shadow-sm">
                    <span id="secretPppoePass" class="text-sm font-geist-mono font-bold text-brand-indigo"></span>
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-slate-400 group-hover/pppoe-pass:text-brand-indigo transition-colors"></i>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $attributes = $__attributesOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $component = $__componentOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__componentOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>

<!-- 2. WAN Diagnostic (Unified) -->
<?php if (isset($component)) { $__componentOriginalfd966394c547f1139e07a9feff4c07c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd966394c547f1139e07a9feff4c07c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.tactical-modal','data' => ['id' => 'wan-modal','title' => ''.e(__('messages.modal_wan_title')).'','icon' => 'satellite','maxWidth' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.tactical-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'wan-modal','title' => ''.e(__('messages.modal_wan_title')).'','icon' => 'satellite','maxWidth' => 'sm']); ?>
     <?php $__env->slot('header', null, []); ?> 
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-relaxed px-4">
            <?php echo e(__('messages.modal_wan_executing')); ?> <br>
            <span id="wanCustomerName" class="text-saas-text-heading block mt-2 text-sm font-headings font-black"></span>
            <span id="wanCustomerUid" class="text-brand-indigo font-geist-mono uppercase"></span>
        </p>
     <?php $__env->endSlot(); ?>

    <input type="hidden" id="wanCustomerId">
    <div id="pingResult" class="hidden p-6 rounded-2xl font-geist-mono text-xs font-bold transition-all border border-transparent"></div>

     <?php $__env->slot('footer', null, []); ?> 
        <button id="btnTestPing" onclick="triggerPingTest()" class="w-full py-5 bg-brand-indigo text-white rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest shadow-glow-indigo flex items-center justify-center transition-all active:scale-95">
            <?php echo e(__('messages.btn_initiate_ping')); ?>

        </button>
     <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $attributes = $__attributesOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__attributesOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd966394c547f1139e07a9feff4c07c8)): ?>
<?php $component = $__componentOriginalfd966394c547f1139e07a9feff4c07c8; ?>
<?php unset($__componentOriginalfd966394c547f1139e07a9feff4c07c8); ?>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // WAN Diagnostic Logic (Restored from Legacy)
    function openWanModal(id, name, uid) {
        document.getElementById('wanCustomerId').value = id;
        document.getElementById('wanCustomerName').innerText = name;
        document.getElementById('wanCustomerUid').innerText = uid;
        document.getElementById('pingResult').classList.add('hidden');
        window.dispatchEvent(new CustomEvent('open-modal-wan-modal'));
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeWanModal() {
        window.dispatchEvent(new CustomEvent('close-modal-wan-modal'));
        document.getElementById('btnTestPing').disabled = false;
        document.getElementById('btnTestPing').innerText = 'START DIAGNOSTIC';
    }

    function triggerPingTest() {
        const id = document.getElementById('wanCustomerId').value;
        const btn = document.getElementById('btnTestPing');
        const resBox = document.getElementById('pingResult');
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Testing Connection...';
        
        resBox.classList.remove('hidden', 'bg-emerald-500/5', 'text-emerald-500', 'border-emerald-500/20', 'bg-danger-rose/5', 'text-danger-rose', 'border-danger-rose/20');
        resBox.classList.add('bg-slate-50', 'text-slate-500', 'border-slate-100');
        resBox.innerHTML = 'Checking status...';
        resBox.classList.remove('hidden');
        
        fetch(`/admin/customers/${id}/test-wan`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(r => r.json())
        .then(data => {
            resBox.classList.remove('bg-slate-50', 'text-slate-500', 'border-slate-100');
            if(data.success) {
                let colorClass = data.latency < 50 ? 'text-emerald-500 bg-emerald-500/5 border-emerald-500/20' : 
                                 (data.latency < 150 ? 'text-amber-500 bg-amber-500/5 border-amber-500/20' : 'text-rose-500 bg-rose-500/5 border-rose-500/20');
                resBox.className = 'p-6 rounded-2xl font-geist-mono text-xs font-bold transition-all border ' + colorClass;
                resBox.innerHTML = '<div class="flex flex-col items-center gap-3 text-center">' +
                                   '<div class="w-10 h-10 rounded-full bg-current/10 flex items-center justify-center mb-1"><i data-lucide="activity" class="w-5 h-5"></i></div>' +
                                   '<span class="text-[10px] uppercase tracking-widest opacity-60">Status Koneksi</span>' +
                                   '<span class="text-xl font-headings font-black tracking-tight uppercase">' + data.message + '</span>' +
                                   '</div>';
            } else {
                resBox.className = 'p-6 rounded-2xl font-geist-mono text-xs font-bold transition-all border text-rose-500 bg-rose-500/5 border-rose-500/20';
                resBox.innerHTML = '<div class="flex flex-col items-center gap-2 text-center"><i data-lucide="alert-circle" class="w-6 h-6"></i><span>' + data.message + '</span></div>';
            }
            if (typeof lucide !== 'undefined') lucide.createIcons();
            btn.disabled = false;
            btn.innerHTML = 'Retry';
        })
        .catch(e => {
            resBox.innerHTML = 'Connection Error';
            btn.disabled = false;
            btn.innerHTML = 'Cancel';
        });
    }
    async function loadTable(url) {
        const overlay = document.getElementById('tableOverlay');
        const gridWrapper = document.getElementById('gridWrapper');
        overlay.classList.remove('hidden');
        try {
            const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newGrid = doc.getElementById('gridWrapper');
            if (newGrid) {
                gridWrapper.innerHTML = newGrid.innerHTML;
                window.history.pushState({}, '', url);
                if (typeof lucide !== 'undefined') lucide.createIcons();
                bindSortLinks();
            }
        } catch (err) { window.location.href = url; }
        finally { overlay.classList.add('hidden'); }
    }

    function bindSortLinks() {
        document.querySelectorAll('.group\\/sort').forEach(link => {
            link.onclick = (e) => { e.preventDefault(); loadTable(link.href); };
        });
        document.querySelectorAll('#paginationWrapper a').forEach(link => {
            link.onclick = (e) => { e.preventDefault(); loadTable(link.href); };
        });
    }

    function submitFilter() {
        const form = document.getElementById('filterForm');
        const params = new URLSearchParams(new FormData(form));
        loadTable(`<?php echo e(route('admin.customers.index')); ?>?${params.toString()}`);
    }

    document.getElementById('filterForm').onsubmit = (e) => { e.preventDefault(); submitFilter(); };
    document.addEventListener('DOMContentLoaded', () => { bindSortLinks(); });


    function showSecret(name, uid, portalPass, pppoeId, pppoePass) {
        document.getElementById('secretCustName').innerText = name;
        document.getElementById('secretUid').innerText = uid || 'NOT_FOUND';
        document.getElementById('secretPortalPass').innerText = portalPass || 'NOT_FOUND';
        document.getElementById('secretPppoeId').innerText = pppoeId || 'NOT_FOUND';
        document.getElementById('secretPppoePass').innerText = pppoePass || 'NOT_FOUND';
        window.dispatchEvent(new CustomEvent('open-modal-secret-modal'));
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }
    
    function hideSecret() { 
        window.dispatchEvent(new CustomEvent('close-modal-secret-modal'));
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/customers/index.blade.php ENDPATH**/ ?>