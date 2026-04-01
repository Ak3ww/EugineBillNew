<?php $__env->startSection('title', 'Deploy New Link Node'); ?>
<?php $__env->startSection('page-title', 'Physical Topology Extension'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 600px; width: 100%; z-index: 10; border-radius: 2.5rem; }
    .odp-marker { background: #6366f1; border: 3px solid white; border-radius: 1rem; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4); transform: rotate(45deg); }
    .odp-marker i { transform: rotate(-45deg); }
    .customer-marker { background: #10b981; border: 2px solid white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3); }
    .leaflet-container { font-family: 'Outfit', sans-serif !important; }
    .leaflet-popup-content-wrapper { border-radius: 1.5rem; padding: 0.5rem; box-shadow: 0 20px 50px rgba(0,0,0,0.1); }
</style>
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Passive Infrastructure Deployment</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Physical Link<br><span class="text-brand-indigo">Provisioning Hub</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Orchestrating Physical Layer Handshakes for ODP: <span class="text-brand-indigo"><?php echo e($odp->name); ?></span>
            </p>
        </div>
        <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.network.odps.cables', $odp),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.network.odps.cables', $odp)),'variant' => 'secondary','size' => 'lg','class' => 'px-8 py-5 shadow-sm/soft italic']); ?>
            <i data-lucide="arrow-left" class="w-5 h-5 mr-3"></i> BACK_TO_LEDGER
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- GIS Choreography Matrix -->
        <div class="lg:col-span-8 space-y-8">
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-4 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-4 relative overflow-hidden group']); ?>
                <div id="map" class="border border-slate-100 shadow-inner/soft"></div>
                
                <div class="absolute bottom-10 left-10 right-10 z-[100] pointer-events-none">
                    <div class="bg-white/90 backdrop-blur-md border border-slate-200/60 p-6 rounded-[2rem] shadow-layered flex items-center justify-between pointer-events-auto animate-in slide-in-from-bottom-10 duration-1000">
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-brand-indigo/5 rounded-2xl flex items-center justify-center text-brand-indigo border border-brand-indigo/10 shadow-sm">
                                <i data-lucide="info" class="w-6 h-6"></i>
                            </div>
                            <div class="space-y-1">
                                <p class="text-[10px] font-outfit font-black text-saas-text-heading uppercase italic tracking-widest leading-none">GIS_ORCHESTRATION_ACTIVE</p>
                                <p class="text-[9px] font-outfit font-bold text-saas-text-muted uppercase italic tracking-tight opacity-60">Select a target subscriber node on the matrix to compute physical requirements.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 px-6 py-3 bg-brand-indigo text-white rounded-xl">
                            <i data-lucide="mouse-pointer-2" class="w-3.5 h-3.5 animate-pulse"></i>
                            <span class="text-[9px] font-outfit font-black uppercase tracking-widest italic leading-none">AWAITING_INPUT</span>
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
        </div>

        <!-- Provisioning Configuration -->
        <div class="lg:col-span-4 h-full">
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-slate-200/60 shadow-layered p-10 h-full sticky top-32']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-slate-200/60 shadow-layered p-10 h-full sticky top-32']); ?>
                <div class="flex items-center gap-4 mb-12">
                    <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo">
                        <i data-lucide="cpu" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic leading-none">Provisioning Parameters</h3>
                </div>

                <form action="<?php echo e(route('admin.network.odps.cables.store', $odp)); ?>" method="POST" class="space-y-10">
                    <?php echo csrf_field(); ?>
                    
                    <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Target Subscriber Entity','name' => 'customer_id']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Target Subscriber Entity','name' => 'customer_id']); ?>
                        <div class="relative">
                            <select id="customer_id" name="customer_id" required class="w-full appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[13px] font-geist font-bold text-saas-text-heading italic outline-none focus:border-brand-indigo shadow-sm/soft cursor-pointer transition-all">
                                <option value="" disabled selected>Select node from matrix...</option>
                                <?php $__currentLoopData = $unassignedCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($customer->id); ?>" data-lat="<?php echo e($customer->latitude); ?>" data-lng="<?php echo e($customer->longitude); ?>">
                                        <?php echo e(strtoupper($customer->name)); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Physical Length Matrix (Meters)','name' => 'cable_length']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Physical Length Matrix (Meters)','name' => 'cable_length']); ?>
                        <div class="relative">
                            <input type="number" id="cable_length" name="cable_length" required readonly class="w-full pl-6 pr-16 py-5 bg-slate-100/50 border border-slate-200 rounded-[2rem] text-[14px] font-geist font-black text-brand-indigo italic tabular-nums outline-none shadow-inner">
                            <div class="absolute inset-y-0 right-6 flex items-center pointer-events-none">
                                <span class="text-[9px] font-outfit font-black text-slate-300 uppercase italic">MTR</span>
                            </div>
                        </div>
                        <p class="text-[8px] font-outfit font-bold text-success-emerald uppercase tracking-widest mt-2 ml-1 italic flex items-center gap-2">
                             <i data-lucide="sparkles" class="w-3 h-3"></i> Computed via Turf.js (+10% Slack)
                        </p>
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

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-8">
                        <?php if (isset($component)) { $__componentOriginale5826d0e058b38c314f227ec61638cb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale5826d0e058b38c314f227ec61638cb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Port Assignment (Max: '.e($odp->capacity).')','name' => 'port_number']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Port Assignment (Max: '.e($odp->capacity).')','name' => 'port_number']); ?>
                            <?php if (isset($component)) { $__componentOriginal945b594ada8772decca2dba05a7d1c4c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal945b594ada8772decca2dba05a7d1c4c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.input','data' => ['type' => 'number','name' => 'port_number','min' => '1','max' => ''.e($odp->capacity).'','value' => ''.e($odp->used_ports + 1).'','required' => true,'class' => 'font-geist font-black italic tabular-nums']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'number','name' => 'port_number','min' => '1','max' => ''.e($odp->capacity).'','value' => ''.e($odp->used_ports + 1).'','required' => true,'class' => 'font-geist font-black italic tabular-nums']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.form-group','data' => ['label' => 'Fiber Schematic Type','name' => 'cable_type']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.form-group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Fiber Schematic Type','name' => 'cable_type']); ?>
                            <div class="relative">
                                <select name="cable_type" class="w-full appearance-none pl-6 pr-12 py-5 bg-slate-50 border border-slate-200 rounded-[2rem] text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-widest italic outline-none focus:border-brand-indigo shadow-sm/soft cursor-pointer transition-all">
                                    <option value="Dropwire 1 Core">Dropwire_1_Core</option>
                                    <option value="Dropwire 2 Core">Dropwire_2_Core</option>
                                    <option value="Precon">Precon_Outdoor</option>
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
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
                    </div>

                    <div class="pt-10">
                        <button type="submit" class="w-full py-8 bg-brand-indigo text-white font-outfit font-black text-[12px] uppercase tracking-[0.3em] rounded-[2.5rem] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all italic flex items-center justify-center gap-4 group">
                            <i data-lucide="satellite-dish" class="w-6 h-6 group-hover:rotate-12 transition-transform duration-500"></i> PUBLISH_LINK_MAP
                        </button>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest text-center mt-6 italic opacity-60 leading-relaxed">
                            Publishing records physical deployment and locks port assignment in the global topology.
                        </p>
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
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const odpLat = <?php echo e($odp->latitude); ?>;
        const odpLng = <?php echo e($odp->longitude); ?>;
        const map = L.map('map', {
            zoomControl: false,
            scrollWheelZoom: false
        }).setView([odpLat, odpLng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        L.control.zoom({ position: 'topright' }).addTo(map);

        // Render ODP Hub Node
        const odpMarker = L.marker([odpLat, odpLng], {
            icon: L.divIcon({
                className: 'custom-marker',
                html: `<div class="odp-marker"><i data-lucide="server" class="w-5 h-5"></i></div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16]
            })
        }).bindPopup(`<div class="p-2"><p class="text-[12px] font-outfit font-black text-brand-indigo uppercase italic tracking-widest leading-none">ODP_HUB: <?php echo e($odp->name); ?></p></div>`).addTo(map);

        // Fetch Subscriber Matrix
        const customers = <?php echo json_encode($unassignedCustomers, 15, 512) ?>;
        let activePolyline = null;
        let markers = [];

        customers.forEach(customer => {
            if (customer.latitude && customer.longitude) {
                let marker = L.marker([customer.latitude, customer.longitude], {
                    icon: L.divIcon({
                        className: 'custom-marker',
                        html: `<div class="customer-marker"><i data-lucide="user" class="w-3.5 h-3.5"></i></div>`,
                        iconSize: [24, 24],
                        iconAnchor: [12, 12]
                    })
                }).bindPopup(`
                    <div class="p-4 space-y-4 text-center min-w-[200px]">
                        <h4 class="text-[14px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight leading-none">${customer.name}</h4>
                        <button onclick="selectCustomer(${customer.id}, ${customer.latitude}, ${customer.longitude})" class="w-full py-3 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl hover:bg-slate-900 transition-all italic">PROVISION_LINK_HERE</button>
                    </div>
                `).addTo(map);
                markers.push(marker);
            }
        });

        if (typeof lucide !== 'undefined') lucide.createIcons();

        // Handle Identity Sync
        document.getElementById('customer_id').addEventListener('change', function(e) {
            let opt = this.options[this.selectedIndex];
            if(opt.value) {
                selectCustomer(opt.value, parseFloat(opt.dataset.lat), parseFloat(opt.dataset.lng));
            }
        });

        // Global Orchestration Function
        window.selectCustomer = function(id, lat, lng) {
            document.getElementById('customer_id').value = id;
            
            if(activePolyline) {
                map.removeLayer(activePolyline);
            }

            // Draw Physical Vector
            activePolyline = L.polyline([
                [odpLat, odpLng],
                [lat, lng]
            ], {
                color: '#6366f1', 
                weight: 4, 
                dashArray: '10, 10',
                opacity: 0.6
            }).addTo(map);
            
            map.fitBounds(activePolyline.getBounds().pad(0.3));

            // Turf.js Calibration Pulse
            var from = turf.point([odpLng, odpLat]);
            var to = turf.point([lng, lat]);
            var distanceKm = turf.distance(from, to, {units: 'kilometers'});
            var distanceMeter = Math.round(distanceKm * 1000);
            
            // Apply 10% Infrastructure Slack
            var actualCable = Math.round(distanceMeter * 1.10);
            document.getElementById('cable_length').value = actualCable;

            // Visual Feedback
            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { message: 'Vector provisioned: ' + actualCable + 'm calculated', type: 'success' } 
            }));
            
            map.closePopup();
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/network/odps/create-cable.blade.php ENDPATH**/ ?>