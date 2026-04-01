<?php $__env->startSection('title', 'Monthly Kinetic Analytics'); ?>
<?php $__env->startSection('page-title-prefix', 'Financial'); ?>
<?php $__env->startSection('page-title-suffix', 'Monthly Report'); ?>

<?php $__env->startSection('topbar-actions'); ?>
    <div class="flex items-center gap-3">
        <form method="GET" class="flex items-center gap-3 bg-white/50 backdrop-blur-sm border border-slate-100 p-2 rounded-2xl">
            <div class="relative">
                <select name="month" class="pl-4 pr-10 py-2 bg-white border border-slate-200 rounded-xl text-[11px] font-plus-jakarta font-black text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none uppercase tracking-wider">
                    <?php for($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo e($m); ?>" <?php echo e($month == $m ? 'selected' : ''); ?>>
                        <?php echo e(\Carbon\Carbon::createFromDate(2000, $m, 1)->translatedFormat('F')); ?>

                    </option>
                    <?php endfor; ?>
                </select>
                <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"></i>
            </div>
            <div class="relative">
                <select name="year" class="pl-4 pr-10 py-2 bg-white border border-slate-200 rounded-xl text-[11px] font-plus-jakarta font-black text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none uppercase tracking-wider">
                    <?php for($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                    <option value="<?php echo e($y); ?>" <?php echo e($year == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                    <?php endfor; ?>
                </select>
                <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"></i>
            </div>
            <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['type' => 'submit','variant' => 'brand','size' => 'sm','class' => 'h-10 px-6 shadow-layered-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'brand','size' => 'sm','class' => 'h-10 px-6 shadow-layered-indigo']); ?>
                <i data-lucide="search" class="w-3.5 h-3.5 mr-2"></i> TRACE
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
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8 animate-in fade-in duration-700 p-8">
    
    <!-- Report Context Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-2">
        <div class="space-y-1">
            <h2 class="text-3xl font-plus-jakarta font-black text-saas-text-heading tracking-tight uppercase leading-none">
                <span class="text-brand-indigo">Financial</span> Trajectory
            </h2>
            <p class="text-[11px] font-montserrat font-bold text-saas-text-muted uppercase tracking-[0.2em]">
                Monthly Operational Review: <?php echo e(\Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y')); ?>

            </p>
        </div>
        
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.reports.export', ['type' => 'revenue', 'period' => 'month', 'month' => $month, 'year' => $year]),'variant' => 'secondary','size' => 'lg','class' => 'shadow-sm border-slate-200 text-slate-600 hover:text-brand-indigo']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.reports.export', ['type' => 'revenue', 'period' => 'month', 'month' => $month, 'year' => $year])),'variant' => 'secondary','size' => 'lg','class' => 'shadow-sm border-slate-200 text-slate-600 hover:text-brand-indigo']); ?>
            <i data-lucide="download" class="w-4 h-4 mr-2"></i> EXPORT DATASET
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

    <!-- Analytics Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-success-emerald/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-success-emerald/30 transition-all']); ?>
            <div class="space-y-3">
                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-none">Gross Monthly Ledger</p>
                <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums">Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']); ?>
            <div class="space-y-3">
                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-none">Collection Efficiency</p>
                <div class="flex items-end gap-2">
                    <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums"><?php echo e($paidInvoices); ?>/<?php echo e($totalInvoices); ?></p>
                    <span class="text-[10px] font-plus-jakarta font-black text-brand-indigo mb-1"><?php echo e($totalInvoices > 0 ? round(($paidInvoices / $totalInvoices) * 100, 1) : 0); ?>%</span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-brand-indigo/30 transition-all']); ?>
            <div class="space-y-3">
                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-none">Network Expansion</p>
                <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums"><?php echo e($newCustomers); ?> <span class="text-xs text-slate-400 font-montserrat">NEW NODES</span></p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm group hover:border-danger-rose/30 transition-all']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm group hover:border-danger-rose/30 transition-all']); ?>
            <div class="space-y-3">
                <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest leading-none">Node Saturation / Churn</p>
                <p class="text-2xl font-plus-jakarta font-black text-saas-text-heading tracking-tighter tabular-nums"><?php echo e($churnedCustomers); ?> <span class="text-xs text-slate-400 font-montserrat">LOST</span></p>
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

    <!-- Trajectory Chart -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm p-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm p-8']); ?>
        <div class="mb-10 flex justify-between items-center">
             <div>
                 <h4 class="text-[14px] font-montserrat font-black text-saas-text-heading uppercase tracking-tight">Daily Value Propagation</h4>
                 <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1">Revenue flux across the temporal month</p>
             </div>
        </div>
        <div class="h-[250px]">
            <canvas id="dailyRevenueChart"></canvas>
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

    <!-- Daily Breakdown Table -->
    <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'border-slate-200 shadow-sm p-0 overflow-hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'border-slate-200 shadow-sm p-0 overflow-hidden']); ?>
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/30">
             <h4 class="text-[12px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest leading-none">Daily Breakdown Ledger</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Temporal Day</th>
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Transaction Volume</th>
                        <th class="px-8 py-4 text-left text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Revenue Impact</th>
                        <th class="px-8 py-4 text-right text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Intelligence</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php $__currentLoopData = $dailyRevenue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-8 py-5">
                            <span class="text-[11px] font-plus-jakarta font-black text-saas-text-heading uppercase tabular-nums">
                                <?php echo e($day['date']); ?> <?php echo e(\Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F')); ?>

                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[11px] font-plus-jakarta font-black text-slate-400 uppercase tracking-tight">
                                <?php echo e($day['count']); ?> INVOICES
                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[12px] font-plus-jakarta font-black <?php echo e($day['revenue'] > 0 ? 'text-success-emerald' : 'text-slate-300'); ?> tabular-nums">
                                Rp<?php echo e(number_format($day['revenue'], 0, ',', '.')); ?>

                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <a href="<?php echo e(route('admin.reports.daily', ['date' => \Carbon\Carbon::createFromDate($year, $month, $day['date'])->toDateString()])); ?>" 
                               class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest hover:text-brand-indigo hover:border-brand-indigo/30 transition-all shadow-sm">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> ANALYZE
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dailyData = <?php echo json_encode($dailyRevenue, 15, 512) ?>;
    const ctx = document.getElementById('dailyRevenueChart').getContext('2d');
    
    // Create Premium Gradient
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)');
    gradient.addColorStop(1, 'rgba(79, 70, 229, 0.05)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: dailyData.map(d => d.date),
            datasets: [{
                label: 'Revenue Stream',
                data: dailyData.map(d => d.revenue),
                backgroundColor: gradient,
                borderColor: '#4f46e5',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: '#4f46e5'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleFont: { family: 'Montserrat', size: 12, weight: '900' },
                    bodyFont: { family: 'Plus Jakarta Sans', size: 11, weight: '700' },
                    padding: 16,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return ' VALUE: Rp' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', drawBorder: false },
                    border: { display: false },
                    ticks: {
                        font: { family: 'Plus Jakarta Sans', weight: '700', size: 9 },
                        callback: function(value) {
                            return 'Rp' + (value/1000000).toFixed(1) + 'M';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { font: { family: 'Plus Jakarta Sans', weight: '800', size: 9 } }
                }
            }
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/reports/monthly.blade.php ENDPATH**/ ?>