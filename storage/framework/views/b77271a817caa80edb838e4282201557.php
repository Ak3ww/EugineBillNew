<?php $__env->startSection('title', 'Network Intelligence — EugineBill'); ?>
<?php $__env->startSection('page-title', 'Peta Jaringan Interaktif'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    /* Leaflet UI Customization for Enterprise Light Theme */
    .leaflet-container { 
        background: #f8fafc !important; 
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }
    .leaflet-popup-content-wrapper { 
        background: rgba(255, 255, 255, 0.95) !important; 
        backdrop-filter: blur(16px); 
        color: #1e293b !important; 
        border: 1px solid rgba(0,0,0,0.05) !important; 
        border-radius: 1.5rem !important; 
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1) !important; 
        padding: 4px;
    }
    .leaflet-popup-tip { 
        background: rgba(255, 255, 255, 0.95) !important; 
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .leaflet-control-zoom {
        border: 1px solid rgba(0,0,0,0.05) !important;
        border-radius: 1rem !important;
        overflow: hidden;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05) !important;
    }
    .leaflet-control-zoom-in, .leaflet-control-zoom-out {
        background: #ffffff !important;
        color: #64748b !important;
        border-bottom: 1px solid rgba(0,0,0,0.05) !important;
    }
    .leaflet-control-zoom-in:hover, .leaflet-control-zoom-out:hover {
        background: #f1f5f9 !important;
        color: #4f46e5 !important;
    }
    .leaflet-control-attribution { 
        background: transparent !important; 
        color: rgba(0,0,0,0.3) !important;
        font-size: 9px !important;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('technician-content'); ?>
<div class="space-y-8 pb-24 animate-in fade-in slide-in-from-bottom-5 duration-700">
    <!-- Overlay Logic Hub -->
    <div class="flex flex-col lg:flex-row items-center justify-between gap-8 px-2">
        <div class="flex items-center gap-6">
            <div class="w-14 h-14 bg-brand-indigo/5 rounded-2xl flex items-center justify-center border border-brand-indigo/10 shadow-sm">
                <i data-lucide="map" class="w-7 h-7 text-brand-indigo"></i>
            </div>
            <div>
                 <h2 class="text-2xl font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight">Live Map <span class="text-brand-indigo">Field Mode</span></h2>
                 <p class="text-[10px] font-montserrat font-bold text-slate-400 uppercase tracking-widest mt-1.5 leading-none">Real-time network distribution & infrastructure monitoring</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-4">
            <button onclick="toggleLayer('odps')" id="btn-odps" class="px-8 py-4 bg-white border border-slate-200 rounded-2xl text-[10px] font-montserrat font-black uppercase tracking-widest text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 transition-all flex items-center gap-3 shadow-sm group">
                <i data-lucide="broadcast" class="w-4 h-4 text-brand-indigo opacity-50 group-hover:opacity-100"></i>
                ODP NODE <span id="status-odps" class="bg-brand-indigo/5 text-brand-indigo px-3 py-1 rounded-lg">LIVE</span>
            </button>
            <button onclick="toggleLayer('customers')" id="btn-customers" class="px-8 py-4 bg-white border border-slate-200 rounded-2xl text-[10px] font-montserrat font-black uppercase tracking-widest text-slate-400 hover:text-success-emerald hover:border-success-emerald/30 transition-all flex items-center gap-3 shadow-sm group">
                <i data-lucide="users" class="w-4 h-4 text-success-emerald opacity-50 group-hover:opacity-100"></i>
                CLIENTS <span id="status-customers" class="bg-success-emerald/5 text-success-emerald px-3 py-1 rounded-lg">LIVE</span>
            </button>
            <button onclick="toggleLayer('cables')" id="btn-cables" class="px-8 py-4 bg-white border border-slate-200 rounded-2xl text-[10px] font-montserrat font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 hover:border-slate-300 transition-all flex items-center gap-3 shadow-sm group">
                <i data-lucide="git-branch" class="w-4 h-4 text-slate-400 opacity-50 group-hover:opacity-100"></i>
                CABLES <span id="status-cables" class="bg-slate-50 text-slate-400 px-3 py-1 rounded-lg">OFF</span>
            </button>
        </div>
    </div>

    <!-- Map Container -->
    <div class="relative bg-white rounded-[3.5rem] border border-slate-200/60 overflow-hidden shadow-premium animate-in group" style="animation-delay: 0.1s">
        <!-- Floating Navigation & Legend -->
        <div class="absolute bottom-10 left-10 z-[500] pointer-events-none hidden md:block">
            <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => '!p-8 !bg-white/80 backdrop-blur-2xl border-slate-200/60 shadow-2xl pointer-events-auto min-w-[300px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '!p-8 !bg-white/80 backdrop-blur-2xl border-slate-200/60 shadow-2xl pointer-events-auto min-w-[300px]']); ?>
                <h4 class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-[0.3em] mb-6 border-b border-slate-100 pb-4">SIMBOLOGY_LEGEND</h4>
                <div class="space-y-5">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 bg-brand-indigo/5 rounded-2xl flex items-center justify-center border border-brand-indigo/10 shadow-sm">
                             <div class="w-3.5 h-3.5 bg-brand-indigo rounded-full shadow-glow-indigo"></div>
                        </div>
                        <span class="text-[10px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest leading-none">ODP Distribution</span>
                    </div>
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 bg-success-emerald/5 rounded-2xl flex items-center justify-center border border-success-emerald/10 shadow-sm">
                             <div class="w-3.5 h-3.5 bg-success-emerald rounded-full shadow-glow-emerald"></div>
                        </div>
                        <span class="text-[10px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest leading-none">Pelanggan Aktif</span>
                    </div>
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 bg-danger-rose/5 rounded-2xl flex items-center justify-center border border-danger-rose/10 shadow-sm">
                             <div class="w-3.5 h-3.5 bg-danger-rose rounded-full shadow-glow-danger"></div>
                        </div>
                        <span class="text-[10px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest leading-none">Suspended/Repair</span>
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

        <div id="map" class="w-full h-[750px] z-10 hover:grayscale-0 transition-all duration-700"></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Map Config
    const mapCenter = [-6.2088, 106.8456];
    const map = L.map('map', {
        zoomControl: true,
        attributionControl: true
    }).setView(mapCenter, 14);
    
    // Premium Light Tile Layer
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; CARTO NETWORK INTELLIGENCE'
    }).addTo(map);

    // Marker Groups
    const odpMarkers = L.layerGroup();
    const customerMarkers = L.layerGroup();
    const cablesLayer = L.layerGroup();

    // Data from Backend
    const odps = <?php echo json_encode($odps ?? [], 15, 512) ?>;
    const customers = <?php echo json_encode($customers ?? [], 15, 512) ?>;

    // Load ODPs
    odps.forEach(odp => {
        if (odp.latitude && odp.longitude) {
            const marker = L.circleMarker([odp.latitude, odp.longitude], {
                radius: 12,
                fillColor: '#4f46e5',
                color: '#fff',
                weight: 3,
                fillOpacity: 0.9,
                className: 'pulse-marker'
            }).bindPopup(`
                <div class="p-6 space-y-5">
                    <div class="flex items-center gap-4 border-b border-slate-50 pb-5">
                        <div class="w-12 h-12 bg-brand-indigo/5 rounded-[1.25rem] flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                             <i data-lucide="box" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight leading-none">${odp.name}</h4>
                            <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest mt-2 block">NODE_IDENT #${odp.id}</span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between text-[10px] font-montserrat font-black uppercase tracking-widest">
                            <span class="text-slate-400">LOAD_CAPACITY:</span>
                            <span class="text-saas-text-heading">${odp.used_ports || 0} / ${odp.total_ports || 0} PORTS</span>
                        </div>
                        <div class="flex justify-between text-[10px] font-montserrat font-black uppercase tracking-widest">
                            <span class="text-slate-400">STATUS_VAL:</span>
                            <span class="text-brand-indigo">HEALTHY_NODE</span>
                        </div>
                    </div>
                    <button class="w-full py-4 bg-slate-50 border border-slate-200 rounded-xl text-[9px] font-montserrat font-black uppercase tracking-widest text-slate-500 hover:bg-brand-indigo hover:text-white hover:border-brand-indigo transition-all mt-4">
                        EXTRACT_NODE_INTEL
                    </button>
                </div>
            `);
            odpMarkers.addLayer(marker);
        }
    });

    // Load Customers
    customers.forEach(customer => {
        if (customer.latitude && customer.longitude) {
            const isActive = customer.status === 'active';
            const marker = L.circleMarker([customer.latitude, customer.longitude], {
                radius: 9,
                fillColor: isActive ? '#10b981' : '#f43f5e',
                color: '#fff',
                weight: 3,
                fillOpacity: 0.9
            }).bindPopup(`
                <div class="p-6 space-y-5">
                    <div class="flex items-center gap-4 border-b border-slate-50 pb-5">
                        <div class="w-12 h-12 ${isActive ? 'bg-success-emerald/5 text-success-emerald border-success-emerald/10' : 'bg-danger-rose/5 text-danger-rose border-danger-rose/10'} rounded-[1.25rem] flex items-center justify-center border">
                             <i data-lucide="user" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-plus-jakarta font-black text-saas-text-heading uppercase tracking-tight leading-none">${customer.name}</h4>
                            <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest mt-2 block">CID: ${customer.customer_id || 'N/A'}</span>
                        </div>
                    </div>
                    <p class="text-[10px] text-saas-text-muted font-montserrat font-bold uppercase tracking-tight line-clamp-2 leading-relaxed opacity-80">
                        ${customer.address || 'LOC_COORDS_UNSPECIFIED'}
                    </p>
                    <div class="flex items-center gap-3">
                         <span class="w-2.5 h-2.5 rounded-full ${isActive ? 'bg-success-emerald animate-pulse shadow-glow-emerald' : 'bg-danger-rose shadow-glow-danger'}"></span>
                         <span class="text-[10px] font-montserrat font-black uppercase text-saas-text-heading tracking-widest">${customer.status}</span>
                    </div>
                    <button class="w-full py-4 bg-slate-50 border border-slate-200 rounded-xl text-[9px] font-montserrat font-black uppercase tracking-widest text-slate-500 hover:bg-brand-indigo hover:text-white hover:border-brand-indigo transition-all mt-4">
                        ENGAGE_SIGNAL_AUDIT
                    </button>
                </div>
            `);
            customerMarkers.addLayer(marker);

            // Connect lines
            if (customer.odp_id) {
                const odp = odps.find(o => o.id === customer.odp_id);
                if (odp && odp.latitude && odp.longitude) {
                    const line = L.polyline([[odp.latitude, odp.longitude], [customer.latitude, customer.longitude]], {
                        color: isActive ? '#4f46e5' : '#f43f5e',
                        weight: 2,
                        dashArray: '8, 12',
                        opacity: 0.4
                    });
                    cablesLayer.addLayer(line);
                }
            }
        }
    });

    // Default layers
    odpMarkers.addTo(map);
    customerMarkers.addTo(map);

    // Auto Center
    const group = new L.featureGroup([odpMarkers, customerMarkers]);
    if (group.getBounds().isValid()) {
        map.fitBounds(group.getBounds().pad(0.1));
    }

    // Toggle Handlers
    let state = { odps: true, customers: true, cables: false };

    function toggleLayer(type) {
        const layers = { odps: odpMarkers, customers: customerMarkers, cables: cablesLayer };
        const btn = document.getElementById('btn-' + type);
        const status = document.getElementById('status-' + type);
        
        state[type] = !state[type];
        
        if (state[type]) {
            map.addLayer(layers[type]);
            status.textContent = 'LIVE';
            status.className = status.className.replace('text-slate-400', '').replace('bg-slate-50', '');
            btn.classList.remove('text-slate-500');
        } else {
            map.removeLayer(layers[type]);
            status.textContent = 'OFF';
            status.className = 'text-slate-400 bg-slate-50 px-3 py-1 rounded-lg';
            btn.classList.add('text-slate-500');
        }
    }

    // Initialize Lucide
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.enterprise.technician', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/technician/map.blade.php ENDPATH**/ ?>