<?php $__env->startSection('title', 'Subscriber Identity Pool Architecture'); ?>
<?php $__env->startSection('page-title-prefix', 'Identity'); ?>
<?php $__env->startSection('page-title-suffix', 'Matrix'); ?>

<?php $__env->startSection('topbar-stats'); ?>
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-success-emerald shadow-sm animate-pulse"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Sessions:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none"><?php echo e(count($onlineUsers)); ?></span>
        </div>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Status:</span>
            <span class="text-[11px] font-headings font-bold text-saas-text-heading leading-none uppercase tracking-tighter"><?php echo e($enabled ? 'READY' : 'OFFLINE'); ?></span>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in pb-20" x-data="{ activeTab: '<?php echo e($activeTab ?? 'overview'); ?>' }">
    <!-- Identity Navigation Matrix -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-12">
        <div class="flex items-center gap-2 p-1 bg-slate-100 border border-slate-200 rounded-2xl shadow-inner w-fit">
            <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'bg-white text-brand-indigo shadow-sm' : 'text-slate-500 hover:text-saas-text-heading'" class="px-8 py-3 rounded-xl text-[10px] font-headings font-black uppercase tracking-widest transition-all">SESSIONS</button>
            <button @click="activeTab = 'users'" :class="activeTab === 'users' ? 'bg-white text-brand-indigo shadow-sm' : 'text-slate-500 hover:text-saas-text-heading'" class="px-8 py-3 rounded-xl text-[10px] font-headings font-black uppercase tracking-widest transition-all">ACCOUNTS</button>
            <button @click="activeTab = 'groups'" :class="activeTab === 'groups' ? 'bg-white text-brand-indigo shadow-sm' : 'text-slate-500 hover:text-saas-text-heading'" class="px-8 py-3 rounded-xl text-[10px] font-headings font-black uppercase tracking-widest transition-all">PROFILES</button>
        </div>
        
        <div x-show="activeTab === 'users'" x-transition>
            <button onclick="_openAddUserModal()" class="px-8 py-3 bg-brand-indigo text-white rounded-xl text-[10px] font-headings font-black uppercase tracking-widest shadow-glow-indigo hover:scale-[1.02] active:scale-98 transition-all flex items-center gap-2">
                <i data-lucide="shield-plus" class="w-4 h-4"></i> PROVISION_USER
            </button>
        </div>
    </div>

    <?php if(!$enabled): ?>
    <div class="p-10 bg-danger-rose/5 border border-danger-rose/10 rounded-[3rem] flex items-center gap-10 animate-pulse">
        <div class="w-20 h-20 rounded-3xl bg-danger-rose/10 flex items-center justify-center text-danger-rose">
            <i data-lucide="zap-off" class="w-10 h-10"></i>
        </div>
        <div class="flex-1">
            <h3 class="text-2xl font-black text-saas-text-heading uppercase tracking-tighter italic">RADIUS_SERVICE_INTERRUPTED</h3>
            <p class="text-[10px] font-headings font-bold text-slate-500 uppercase tracking-widest mt-2 leading-relaxed italic">The Radius service is currently disconnected. Users will not be able to authenticate. Re-enable in <a href="<?php echo e(route('admin.settings.integrations')); ?>" class="text-brand-indigo underline decoration-2 underline-offset-4 hover:text-brand-indigo/80 transition-all font-black">SYSTEM_INTEGRATIONS</a>.</p>
        </div>
    </div>
    <?php else: ?>
    
    <!-- Tab: Overview (Live Sessions) -->
    <div x-show="activeTab === 'overview'" x-transition class="space-y-10">
        <!-- Live Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200/60 shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200/60 shadow-sm']); ?>
                <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest block mb-4 italic">TOTAL_ACTIVE_NODES</span>
                <div class="flex items-center gap-6">
                    <span class="text-5xl font-black text-success-emerald tracking-tighter font-mono italic"><?php echo e(count($onlineUsers)); ?></span>
                    <div class="relative w-4 h-4">
                        <div class="absolute inset-0 bg-success-emerald rounded-full animate-ping opacity-25"></div>
                        <div class="relative w-4 h-4 bg-success-emerald rounded-full shadow-sm"></div>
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

        <div class="bg-white border border-slate-200 rounded-[3rem] overflow-hidden shadow-sm">
            <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['headers' => ['Username', 'Router_NAS', 'Assigned_IP', 'Uptime', 'Telemetry', 'Actions']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Username', 'Router_NAS', 'Assigned_IP', 'Uptime', 'Telemetry', 'Actions'])]); ?>
                <?php $__empty_1 = true; $__currentLoopData = $onlineUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-slate-50 transition-colors border-b border-slate-100 last:border-0">
                    <td class="px-8 py-6">
                        <span class="text-[12px] font-black font-mono text-saas-text-heading tracking-tight uppercase italic"><?php echo e($user->username); ?></span>
                        <p class="text-[8px] font-headings font-black text-success-emerald uppercase tracking-widest mt-1 italic">SESSION_AUTHORIZED</p>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[11px] font-black text-slate-400 font-mono uppercase italic tracking-tighter"><?php echo e($user->nasipaddress); ?></span>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[11px] font-black text-brand-indigo font-mono uppercase italic tracking-widest"><?php echo e($user->framedipaddress); ?></span>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[11px] font-black text-slate-500 uppercase tracking-tight font-mono italic">
                            <?php echo e(\Carbon\Carbon::parse($user->acctstarttime)->diffForHumans(null, true)); ?>

                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-3">
                                <i data-lucide="arrow-down" class="w-3.5 h-3.5 text-success-emerald"></i>
                                <span class="text-[11px] font-black text-saas-text-heading font-mono italic"><?php echo e(number_format($user->acctinputoctets / 1048576, 2)); ?> <span class="text-[8px] text-slate-400">MB</span></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i data-lucide="arrow-up" class="w-3.5 h-3.5 text-brand-indigo"></i>
                                <span class="text-[11px] font-black text-saas-text-heading font-mono italic"><?php echo e(number_format($user->acctoutputoctets / 1048576, 2)); ?> <span class="text-[8px] text-slate-400">MB</span></span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <form action="<?php echo e(route('admin.radius.disconnect')); ?>" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="username" value="<?php echo e($user->username); ?>">
                            <button type="submit" class="px-6 py-3 bg-danger-rose/5 hover:bg-danger-rose text-danger-rose hover:text-white border border-danger-rose/10 rounded-xl font-headings font-black text-[9px] uppercase tracking-widest transition-all shadow-sm active:scale-95" onclick="return confirm('Disconnect this user session?')">
                                KILL_SESSION
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <!-- Component handles empty -->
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
        </div>
    </div>

    <!-- Tab: Users (Registry) -->
    <div x-show="activeTab === 'users'" x-transition class="space-y-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex-1 max-w-2xl bg-slate-50 border border-slate-200 p-8 rounded-[2.5rem] flex items-center gap-6">
                <div class="w-14 h-14 bg-brand-indigo/5 rounded-2xl flex items-center justify-center text-brand-indigo shadow-inner">
                    <i data-lucide="key" class="w-6 h-6"></i>
                </div>
                <div class="text-[11px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-relaxed italic">
                    <span class="text-saas-text-heading font-black">Identity_Database_Registry</span> Managed via Radius mapping. Direct provisioning mode active for system overrides.
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-[3rem] overflow-hidden shadow-sm">
            <?php if (isset($component)) { $__componentOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b55a89e54cbf3ab9ef1736697f950b0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.data-table','data' => ['headers' => ['Username', 'Auth Strategy', 'Operation_Logs']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['headers' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Username', 'Auth Strategy', 'Operation_Logs'])]); ?>
                <?php if($users): ?>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="group hover:bg-slate-50 transition-colors border-b border-slate-100 last:border-0">
                        <td class="px-8 py-6">
                            <span class="text-[13px] font-black font-mono text-saas-text-heading tracking-tight uppercase italic"><?php echo e($user->username); ?></span>
                            <p class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-widest mt-1 italic tracking-[0.2em] opacity-60">SYSTEM_RECORD_ID</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <span class="px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-[9px] font-headings font-black text-slate-500 uppercase tracking-widest italic shadow-inner">STANDARD_AES_AUTH</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <a href="<?php echo e(route('admin.radius.history', $user->username)); ?>" class="w-10 h-10 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-brand-indigo transition-all shadow-sm" title="Login Logs">
                                    <i data-lucide="scroll-text" class="w-4 h-4"></i>
                                </a>
                                <form action="<?php echo e(route('admin.radius.suspend')); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="username" value="<?php echo e($user->username); ?>">
                                    <button type="submit" class="w-10 h-10 bg-white hover:bg-warning-amber/10 border border-slate-200 hover:border-warning-amber/30 rounded-xl flex items-center justify-center text-slate-400 hover:text-warning-amber transition-all shadow-sm" title="Suspend Account">
                                        <i data-lucide="pause-circle" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                <form action="<?php echo e(route('admin.radius.users.delete')); ?>" method="POST" class="inline" onsubmit="return confirm('Permanently delete this user?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <input type="hidden" name="username" value="<?php echo e($user->username); ?>">
                                    <button type="submit" class="w-10 h-10 bg-white hover:bg-danger-rose/10 border border-slate-200 hover:border-danger-rose/30 rounded-xl flex items-center justify-center text-slate-400 hover:text-danger-rose transition-all shadow-sm" title="Delete User">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <!-- Data Table handles empty -->
                    <?php endif; ?>
                <?php endif; ?>
    
                 <?php $__env->slot('footer', null, []); ?> 
                    <?php if($users && $users->hasPages()): ?>
                    <div class="p-8 border-t border-slate-100 bg-slate-50/50">
                        <?php echo e($users->appends(['tab' => 'users'])->links('vendor.pagination.enterprise')); ?>

                    </div>
                    <?php endif; ?>
                 <?php $__env->endSlot(); ?>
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
        </div>
    </div>

    <!-- Tab: Groups (Sync Logic) -->
    <div x-show="activeTab === 'groups'" x-transition class="space-y-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1">
                <h3 class="text-2xl font-black text-saas-text-heading tracking-tighter uppercase italic">Bandwidth Profile Sync</h3>
                <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-[0.3em] mt-2 italic flex items-center gap-3">
                    <span class="w-10 h-[1px] bg-brand-indigo"></span>
                    Update local profiles.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pkg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $groupName = $pkg->mikrotik_profile;
                    $hasGroup = isset($groups[$groupName]);
                ?>
                <div class="bg-white border <?php echo e($hasGroup ? 'border-success-emerald/20' : 'border-slate-200'); ?> rounded-[3rem] p-10 shadow-sm group relative overflow-hidden h-full flex flex-col justify-between transition-all hover:border-brand-indigo/30">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-8">
                           <span class="text-[10px] font-headings font-black <?php echo e($hasGroup ? 'text-success-emerald' : 'text-slate-400'); ?> uppercase tracking-[0.2em] italic">
                               <i data-lucide="cpu" class="w-3.5 h-3.5 inline-block mr-1"></i> <?php echo e($groupName); ?>

                           </span>
                           <?php if($hasGroup): ?>
                           <div class="flex items-center gap-2 px-3 py-1 bg-success-emerald/5 border border-success-emerald/10 rounded-full">
                               <span class="text-[8px] font-headings font-black text-success-emerald uppercase tracking-widest">SYNCED</span>
                               <i data-lucide="check" class="w-3 h-3 text-success-emerald"></i>
                           </div>
                           <?php endif; ?>
                        </div>
                        <h4 class="text-2xl font-black text-saas-text-heading tracking-tight uppercase mb-6 italic"><?php echo e($pkg->name); ?></h4>
                        <div class="space-y-4 border-t border-slate-100 pt-6">
                            <div class="flex items-center justify-between">
                                <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest">Bandwidth</span>
                                <span class="text-lg font-black text-brand-indigo font-mono tracking-tighter"><?php echo e($pkg->speed); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 pt-10">
                        <button onclick="_openSyncModal(<?php echo e($pkg->id); ?>, '<?php echo e(addslashes($pkg->name)); ?>', '<?php echo e($pkg->speed); ?>')" 
                                class="w-full py-4 rounded-2xl font-headings font-black text-[10px] uppercase tracking-[0.2em] transition-all <?php echo e($hasGroup ? 'bg-slate-50 border border-slate-200 text-slate-500 hover:bg-brand-indigo hover:text-white hover:border-brand-indigo' : 'bg-brand-indigo text-white shadow-glow-indigo'); ?>">
                            <?php echo e($hasGroup ? 'UPDATE_SYNC' : 'COMMIT_SYNC'); ?>

                        </button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="lg:col-span-3 py-48 text-center opacity-30 italic">
                    <i data-lucide="package-search" class="w-16 h-16 mx-auto mb-6 text-slate-700"></i>
                    <p class="text-[10px] font-black uppercase tracking-[0.5em]">No Plans Found in System Registry</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Premium Modals Layer -->
<?php if($enabled): ?>
<!-- Add User Modal Layer -->
<div id="addUserModalOverlay" class="fixed inset-0 z-[5000] hidden animate-in fade-in duration-300">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm shadow-inner" onclick="_closeAddUserModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg px-6">
        <div class="bg-white rounded-[3rem] border border-slate-200 shadow-2xl overflow-hidden scale-in">
            <div class="p-10 border-b border-slate-100 bg-slate-50/80">
                <h3 class="text-2xl font-black text-saas-text-heading tracking-tighter uppercase italic">Add_New_Identity</h3>
                <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-[0.2em] mt-2 italic flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-brand-indigo rounded-full"></span> Create a new Radius user account.
                </p>
            </div>
            <div class="p-10 space-y-6">
                <form action="<?php echo e(route('admin.radius.users.store')); ?>" method="POST" class="space-y-6">
                    <?php echo csrf_field(); ?>
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Username','icon' => 'user']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Username','icon' => 'user']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'username','required' => true,'placeholder' => 'Account identity','class' => 'bg-slate-50 uppercase font-black italic text-[11px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'username','required' => true,'placeholder' => 'Account identity','class' => 'bg-slate-50 uppercase font-black italic text-[11px]']); ?>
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
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Password','icon' => 'lock']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Password','icon' => 'lock']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'password','name' => 'password','required' => true,'placeholder' => '••••••••','class' => 'bg-slate-50']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'password','name' => 'password','required' => true,'placeholder' => '••••••••','class' => 'bg-slate-50']); ?>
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
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Network Profile','icon' => 'layers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Network Profile','icon' => 'layers']); ?>
                        <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['name' => 'groupname','placeholder' => 'Internet profile name','class' => 'bg-slate-50 uppercase font-headings font-bold text-[10px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'groupname','placeholder' => 'Internet profile name','class' => 'bg-slate-50 uppercase font-headings font-bold text-[10px]']); ?>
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
                    
                    <div class="flex gap-4 pt-4">
                        <button type="button" onclick="_closeAddUserModal()" class="flex-1 py-4 bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-500 font-headings font-black text-[10px] uppercase tracking-widest rounded-xl transition-all">ABORT</button>
                        <button type="submit" class="flex-1 py-4 bg-brand-indigo text-white font-headings font-black text-[10px] uppercase tracking-[0.2em] rounded-xl transition-all shadow-glow-indigo hover:scale-102">PROVISION</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Sync Confirmation Layer -->
<div id="syncModalOverlay" class="fixed inset-0 z-[5000] hidden animate-in fade-in duration-300">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="_closeSyncModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg px-6">
        <div class="bg-white rounded-[3rem] border border-slate-200 shadow-2xl overflow-hidden scale-in">
            <div class="p-10 border-b border-slate-100 bg-brand-indigo text-white">
                <h3 class="text-3xl font-black tracking-tighter uppercase italic">POOL_INTEGRATION</h3>
                <p class="text-[10px] font-headings font-bold uppercase tracking-widest mt-1 opacity-80" id="syncModalSubtitleText">UPDATING_IDENTITY_DB...</p>
            </div>
            <div class="p-10 space-y-8">
                <form action="<?php echo e(route('admin.radius.groups.sync')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="package_id" id="syncPackageId">
                    <div class="bg-slate-50 border border-slate-200 p-8 rounded-[2.5rem] text-center space-y-3 shadow-inner">
                        <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest italic">THROUGHPUT_LIMITER</span>
                        <div class="text-5xl font-black text-saas-text-heading font-mono tracking-tighter italic" id="syncModalSpeedText">10M/10M</div>
                    </div>
                    <p class="text-[10px] font-headings font-bold text-slate-400 text-center uppercase tracking-widest leading-relaxed mt-8 italic">This action will synchronize the bandwidth limits in the Radius core database for this identity profile.</p>
                    <div class="flex gap-4 mt-10">
                        <button type="button" onclick="_closeSyncModal()" class="flex-1 py-4 bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-500 font-headings font-black text-[10px] uppercase tracking-widest rounded-xl transition-all">ABORT</button>
                        <button type="submit" class="flex-1 py-4 bg-brand-indigo text-white font-headings font-black text-[10px] uppercase tracking-[0.2em] rounded-xl transition-all shadow-glow-indigo">EXECUTE_SYNC</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
function _openAddUserModal() {
    document.getElementById('addUserModalOverlay').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function _closeAddUserModal() {
    document.getElementById('addUserModalOverlay').classList.add('hidden');
    document.body.style.overflow = '';
}
function _openSyncModal(id, name, speed) {
    document.getElementById('syncPackageId').value = id;
    document.getElementById('syncModalSubtitleText').innerText = "SYNC_OP: " + name.toUpperCase();
    document.getElementById('syncModalSpeedText').innerText = speed;
    document.getElementById('syncModalOverlay').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function _closeSyncModal() {
    document.getElementById('syncModalOverlay').classList.add('hidden');
    document.body.style.overflow = '';
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/radius/index.blade.php ENDPATH**/ ?>