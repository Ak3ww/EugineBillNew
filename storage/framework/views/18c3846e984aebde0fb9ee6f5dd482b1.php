<?php $__env->startSection('title', 'GIS Network Matrix: Geographic Intelligence'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
<style>
    #map { 
        height: 450px;
        width: 100%;
        border-radius: 2rem; 
        z-index: 10; 
        border: 2px solid rgba(0,0,0,0.05);
    }
    @media (min-width: 1024px) { 
        #map { height: calc(100vh - 350px); min-height: 650px; } 
    }
    
    /* Premium ODP Markers */
    .odp-marker { 
        background: #ffffff; 
        border: 2.5px solid; 
        border-radius: 0.85rem; 
        width: 44px; 
        height: 44px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); 
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
    }
    .odp-marker i { font-size: 18px; stroke-width: 2.5; }
    .odp-marker:hover { transform: scale(1.15) rotate(5deg) translateY(-8px); z-index: 1000 !important; box-shadow: 0 20px 35px -10px rgba(0,0,0,0.2); }
    
    .odp-marker.active { border-color: #6366f1; color: #6366f1; background: #f5f3ff; } 
    .odp-marker.full { border-color: #f43f5e; color: #f43f5e; background: #fff1f2; } 
    .odp-marker.maintenance { border-color: #f59e0b; color: #f59e0b; background: #fffbeb; } 

    /* Customer Pulse Markers */
    .customer-pulse {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 3px solid #ffffff;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
        position: relative;
    }
    .customer-pulse::after {
        content: '';
        position: absolute;
        inset: -8px;
        border-radius: 50%;
        border: 2px solid currentColor;
        opacity: 0;
        animation: marker-pulse 2s infinite;
    }
    @keyframes marker-pulse {
        0% { transform: scale(0.5); opacity: 0.8; }
        100% { transform: scale(1.5); opacity: 0; }
    }

    /* Premium Popup Styling */
    .leaflet-popup-content-wrapper { 
        background: rgba(255, 255, 255, 0.98) !important; 
        backdrop-filter: blur(12px); 
        border: 1px solid rgba(226, 232, 240, 0.8) !important; 
        border-radius: 1.5rem !important; 
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1) !important; 
        padding: 4px; 
    }
    .leaflet-popup-tip { background: rgba(255, 255, 255, 0.98) !important; }

    /* Cluster Aesthetics */
    .marker-cluster-small div, .marker-cluster-medium div, .marker-cluster-large div { 
        background-color: #6366f1 !important; 
        color: white !important; 
        font-family: 'Plus Jakarta Sans', sans-serif !important; 
        font-weight: 900; 
        border: 3px solid #ffffff;
    }

    /* Map Controls Customization */
    .leaflet-control-layers { 
        background: white !important; 
        border: 1px solid #e2e8f0 !important; 
        border-radius: 1rem !important; 
        padding: 8px !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-weight: 800;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="pt-0 -mt-2 md:-mt-6 pb-12 animate-in fade-in slide-in-from-bottom-3 duration-700 overflow-x-hidden">
    <div class="max-w-7xl mx-auto px-4 md:px-6 space-y-4 md:space-y-6">
        
        <!-- Indigo Styled Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 p-5 md:p-10 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2rem] md:rounded-[2.5rem] relative overflow-hidden group shadow-sm transition-all">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-brand-indigo/5 rounded-full blur-3xl pointer-events-none group-hover:scale-110 transition-transform duration-1000"></div>
            
            <div class="space-y-3 relative z-10 w-full">
                <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/10 border border-brand-indigo/20 rounded-full">
                    <span class="text-[8px] md:text-[9px] font-headings font-black text-brand-indigo uppercase tracking-[0.3em] leading-none">Geographic Intelligence Center</span>
                </div>
                <div class="space-y-1">
                    <h1 class="text-2xl md:text-5xl font-headings font-black text-saas-text-heading tracking-tight uppercase leading-none">
                        Peta <span class="text-brand-indigo">Jaringan</span> GIS
                    </h1>
                    <p class="text-slate-400 text-[10px] md:text-[11px] font-bold uppercase tracking-widest mt-2 opacity-80 max-w-2xl">
                        Visualisasi spasial infrastruktur fiber optik dan topologi pelanggan secara real-time.
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 relative z-10 w-full md:w-auto">
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['route' => route('admin.network.odps.index'),'variant' => 'secondary','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.network.odps.index')),'variant' => 'secondary','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-sm']); ?>
                    <i data-lucide="layout-grid" class="w-4 h-4 mr-2"></i> Manajemen ODP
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
                <?php if (isset($component)) { $__componentOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac8d5dbed2d4c11207c11f9aa4ad04f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.button','data' => ['variant' => 'brand','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-layered-indigo','onclick' => 'resetView()']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'brand','size' => 'lg','class' => 'flex-1 md:flex-none !rounded-2xl !py-4 shadow-layered-indigo','onclick' => 'resetView()']); ?>
                    <i data-lucide="crosshair" class="w-4 h-4 mr-2"></i> Re-Center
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

        <!-- GIS Ecosystem Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-start">
            
            <!-- Sidebar Legend (Universal Responsive) -->
            <div class="lg:col-span-3 space-y-4 md:space-y-6">
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-white/40 shadow-xl !rounded-[2rem] p-6 md:p-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-white/40 shadow-xl !rounded-[2rem] p-6 md:p-8']); ?>
                    <h3 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-[0.2em] mb-8 flex items-center gap-2">
                        <i data-lucide="zap" class="w-4 h-4 text-brand-indigo"></i> Infrastruktur Legend
                    </h3>
                    
                    <div class="space-y-4">
                        <button onclick="filterMap('active')" class="w-full flex items-center justify-between group p-4 border border-slate-50 rounded-2xl hover:border-brand-indigo/20 hover:bg-slate-50 transition-all text-left">
                            <div class="flex items-center gap-4">
                                <div class="w-9 h-9 rounded-xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center text-brand-indigo font-black">
                                    <i data-lucide="radio" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight">Node Aktif</p>
                                    <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Status: OK</p>
                                </div>
                            </div>
                        </button>

                        <button onclick="filterMap('full')" class="w-full flex items-center justify-between group p-4 border border-slate-50 rounded-2xl hover:border-danger-rose/20 hover:bg-slate-50 transition-all text-left">
                            <div class="flex items-center gap-4">
                                <div class="w-9 h-9 rounded-xl bg-danger-rose/5 border border-danger-rose/10 flex items-center justify-center text-danger-rose font-black">
                                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight">Port Full</p>
                                    <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Status: Saturated</p>
                                </div>
                            </div>
                        </button>

                        <button onclick="filterMap('maintenance')" class="w-full flex items-center justify-between group p-4 border border-slate-50 rounded-2xl hover:border-warning-amber/20 hover:bg-slate-50 transition-all text-left">
                            <div class="flex items-center gap-4">
                                <div class="w-9 h-9 rounded-xl bg-warning-amber/5 border border-warning-amber/10 flex items-center justify-center text-warning-amber font-black">
                                    <i data-lucide="settings" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-tight">Maintenis</p>
                                    <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Status: Locked</p>
                                </div>
                            </div>
                        </button>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-brand-indigo/[0.02] border-brand-indigo/10 !rounded-[2rem] p-6 shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-brand-indigo/[0.02] border-brand-indigo/10 !rounded-[2rem] p-6 shadow-sm']); ?>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="customer-pulse text-success-emerald" style="color: #10b981; background: #10b981"></div>
                            <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Subscriber Aktif</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="customer-pulse text-danger-rose" style="color: #f43f5e; background: #f43f5e"></div>
                            <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest">Terputus / LOS</span>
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

            <!-- Main Map Canvas -->
            <div class="lg:col-span-9 flex flex-col gap-6">
                <!-- Quick Focus Control -->
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-white/40 shadow-xl !rounded-[2rem] p-2 relative overflow-hidden group']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-white/40 shadow-xl !rounded-[2rem] p-2 relative overflow-hidden group']); ?>
                    <div class="relative group w-full">
                        <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none text-slate-300 group-focus-within:text-brand-indigo transition-colors">
                            <i data-lucide="search" class="w-4 h-4" style="stroke-width: 3"></i>
                        </div>
                        <input type="text" id="nodeSearch" placeholder="CARI NAMA BOX ODP ATAU KODE..." 
                               class="w-full pl-14 pr-8 py-5 bg-slate-50/50 border border-slate-100 rounded-3xl text-[12px] font-headings font-black text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all placeholder:text-slate-300">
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

                <!-- GIS Render HUB -->
                <?php if (isset($component)) { $__componentOriginala8f189cc4b470011763d27e1a36454c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8f189cc4b470011763d27e1a36454c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.enterprise.premium-card','data' => ['class' => 'bg-white border-white/40 shadow-2xl !rounded-[3rem] p-2 overflow-hidden relative min-h-[450px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('enterprise.premium-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-white/40 shadow-2xl !rounded-[3rem] p-2 overflow-hidden relative min-h-[450px]']); ?>
                    <div id="map"></div>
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
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script>
    document.addEventListener('turbo:load', function() {
        const mapEl = document.getElementById('map');
        if(!mapEl) return;

        // GIS Engine Initialization
        const map = L.map('map', { 
            zoomControl: false,
            attributionControl: true
        }).setView([-6.2088, 106.8456], 13);

        L.control.zoom({ position: 'bottomright' }).addTo(map);

        // Tile Layers (Google Hybrid Standard)
        const googleHybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 22,
            subdomains:['mt0','mt1','mt2','mt3'],
            attribution: '© Google Satellite Hybrid'
        }).addTo(map);

        // Size Recalibration
        setTimeout(() => map.invalidateSize(), 500);

        // Topology Data Seeder
        const odps = <?php echo json_encode($odps, 15, 512) ?>;
        const markers = L.markerClusterGroup({
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false,
            zoomToBoundsOnClick: true,
            maxClusterRadius: 40
        });

        const allMarkersArray = [];

        odps.forEach(odp => {
            if (!odp.latitude || !odp.longitude) return;

            const statusClass = odp.status === 'active' ? 'active' : (odp.status === 'full' ? 'full' : 'maintenance');
            const iconName = odp.status === 'active' ? 'radio' : (odp.status === 'full' ? 'alert-circle' : 'settings');
            
            const marker = L.marker([odp.latitude, odp.longitude], {
                icon: L.divIcon({
                    className: 'custom-marker',
                    html: `<div class="odp-marker ${statusClass}"><i data-lucide="${iconName}"></i></div>`,
                    iconSize: [44, 44],
                    iconAnchor: [22, 22],
                    popupAnchor: [0, -22]
                }),
                status: odp.status,
                nodeName: odp.name.toUpperCase(),
                nodeCode: odp.code.toUpperCase()
            });

            const usagePercent = odp.capacity > 0 ? (( (odp.capacity - odp.available_ports) / odp.capacity) * 100).toFixed(0) : 0;
            const colorHex = odp.status === 'active' ? '#6366f1' : (odp.status === 'full' ? '#f43f5e' : '#f59e0b');

            marker.bindPopup(`
                <div class="p-4 w-64 space-y-5 flex flex-col">
                    <div class="flex justify-between items-start border-b border-slate-50 pb-4">
                        <div class="space-y-1">
                            <h3 class="font-headings font-black text-[13px] text-saas-text-heading leading-none uppercase">${odp.name}</h3>
                            <p class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none opacity-60">${odp.code}</p>
                        </div>
                        <span class="px-2.5 py-1 text-[8px] font-headings font-black uppercase tracking-widest rounded-lg ${odp.status === 'active' ? 'bg-brand-indigo/10 text-brand-indigo' : 'bg-danger-rose/10 text-danger-rose'}">
                            ${odp.status}
                        </span>
                    </div>
                    
                    <div class="bg-slate-50 p-4 rounded-3xl border border-slate-100/50 space-y-3">
                        <div class="flex justify-between items-end">
                            <p class="text-[9px] font-headings font-black text-slate-400 uppercase">SATURASI PORT</p>
                            <p class="text-[12px] font-headings font-black text-saas-text-heading tabular-nums">${usagePercent}%</p>
                        </div>
                        <div class="w-full bg-slate-200/50 rounded-full h-1.5 overflow-hidden">
                            <div class="h-full transition-all duration-1000" style="width: ${usagePercent}%; background-color: ${colorHex}"></div>
                        </div>
                    </div>

                    <a href="/admin/network/odps/${odp.id}" class="block w-full py-4 bg-brand-indigo text-white text-center rounded-2xl text-[9px] font-headings font-black uppercase tracking-[0.2em] shadow-lg active:scale-95 transition-all">
                        DRILL DOWN NODE
                    </a>
                </div>
            `, { minWidth: 260 });

            marker.on('popupopen', () => lucide.createIcons());
            markers.addLayer(marker);
            allMarkersArray.push(marker);

            // Cabling Overlay Topology
            if(odp.cable_routes && odp.cable_routes.length > 0) {
                odp.cable_routes.forEach(route => {
                    let cust = route.customer;
                    if(cust && cust.latitude && cust.longitude) {
                        let cLat = parseFloat(cust.latitude), cLng = parseFloat(cust.longitude);
                        let oLat = parseFloat(odp.latitude), oLng = parseFloat(odp.longitude);

                        L.polyline([[oLat, oLng], [cLat, cLng]], {
                            color: cust.status === 'active' ? '#6366f1' : '#f43f5e',
                            weight: 3,
                            opacity: 0.5,
                            dashArray: '8, 12'
                        }).addTo(map);

                        const pulseColor = cust.status === 'active' ? '#10b981' : '#f43f5e';
                        const cMarker = L.marker([cLat, cLng], {
                            icon: L.divIcon({
                                className: 'customer-node',
                                html: `<div class="customer-pulse" style="color: ${pulseColor}; background: ${pulseColor}"></div>`,
                                iconSize: [20, 20],
                                iconAnchor: [10, 10]
                            })
                        });
                        markers.addLayer(cMarker);
                    }
                });
            }
        });

        map.addLayer(markers);
        lucide.createIcons();

        // Control Registry
        window.resetView = function() {
             if (allMarkersArray.length > 0) {
                const group = new L.featureGroup(allMarkersArray);
                map.flyToBounds(group.getBounds().pad(0.2), { duration: 1.5 });
            }
        };

        window.filterMap = function(status) {
            markers.clearLayers();
            const filtered = allMarkersArray.filter(m => m.options.status === status);
            if(filtered.length > 0) {
                markers.addLayers(filtered);
                const group = new L.featureGroup(filtered);
                map.flyToBounds(group.getBounds().pad(0.35), { duration: 1.2 });
            }
        };

        // Node Lookup Protocol
        document.getElementById('nodeSearch').addEventListener('keyup', (e) => {
            const query = e.target.value.toUpperCase();
            if(query.length < 2) return;
            const found = allMarkersArray.find(m => m.options.nodeName.includes(query) || m.options.nodeCode.includes(query));
            if(found) {
                map.flyTo(found.getLatLng(), 18, { duration: 1.5 });
                found.openPopup();
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.enterprise.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/network/map.blade.php ENDPATH**/ ?>