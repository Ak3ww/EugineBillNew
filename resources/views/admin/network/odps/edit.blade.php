@extends('layouts.enterprise.admin')

@section('title', 'Site Recalibration: ' . $odp->name)

@section('topbar-stats')
    <div class="flex items-center gap-3 overflow-x-auto no-scrollbar py-1">
        <x-enterprise.back-button :href="route('admin.network.odps.show', $odp)" />
        <div class="h-6 w-px bg-slate-200 shrink-0"></div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-warning-amber animate-pulse"></span>
            <span class="text-[10px] font-headings font-black text-slate-400 uppercase tracking-widest leading-none">Rekalibrasi Node Infrastruktur</span>
        </div>
    </div>
@endsection

@section('content')
<!-- Leaflet Support -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    #map { height: 500px; width: 100%; z-index: 10; cursor: crosshair; }
    .custom-odp-marker { display: flex; align-items: center; justify-content: center; background: #f59e0b; border: 3px solid white; border-radius: 8px; box-shadow: 0 10px 20px rgba(245, 158, 11, 0.4); transform: rotate(45deg); width: 24px !important; height: 24px !important; }
    .leaflet-container { font-family: 'Geist', sans-serif !important; border-radius: 2.5rem; overflow: hidden; border: 2px solid rgba(0,0,0,0.05); }
    
    /* Search Hub Styling */
    .search-hub-container {
        position: absolute;
        top: 20px;
        left: 20px;
        right: 20px;
        z-index: 1000;
        pointer-events: none;
    }
    .search-hub-input {
        pointer-events: auto;
        width: 100%;
        max-width: 500px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 1.5rem;
        padding: 16px 24px 16px 56px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 13px;
        color: #1e293b;
        box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15);
        outline: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .search-hub-input:focus {
        border-color: #6366f1;
        box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.25);
        transform: translateY(-2px);
    }
    .search-hub-input:focus + .search-icon { color: #6366f1; }
    
    .search-hub-loading {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }
</style>

<div class="pt-0 -mt-2 md:-mt-6 pb-24 animate-in fade-in slide-in-from-bottom-3 duration-700">
    <div class="max-w-7xl mx-auto px-4 md:px-6 space-y-4 md:space-y-8">
        
        <!-- Indigo Managed Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 p-5 md:p-10 bg-brand-indigo/[0.03] border border-brand-indigo/10 rounded-[2rem] md:rounded-[2.5rem] relative overflow-hidden group shadow-sm transition-all">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-brand-indigo/5 rounded-full blur-3xl pointer-events-none group-hover:scale-110 transition-transform duration-1000"></div>
            
            <div class="flex items-center gap-6 relative z-10 w-full">
                <div class="w-14 h-14 md:w-20 md:h-20 bg-warning-amber text-white rounded-3xl flex items-center justify-center shadow-glow-indigo rotate-[4deg] shrink-0">
                    <i data-lucide="settings-2" class="w-7 h-7 md:w-10 md:h-10 fill-current"></i>
                </div>
                <div class="space-y-2">
                    <div class="inline-flex items-center px-4 py-1.5 bg-warning-amber/10 border border-warning-amber/20 rounded-full">
                        <span class="text-[8px] md:text-[9px] font-headings font-black text-warning-amber uppercase tracking-[0.3em] leading-none">Recalibration Protocol</span>
                    </div>
                    <h1 class="text-2xl md:text-5xl font-headings font-black text-saas-text-heading tracking-tight uppercase leading-none">
                        Edit <span class="text-warning-amber">Node</span> ODP
                    </h1>
                </div>
            </div>
            
            <div class="flex items-center gap-3 relative z-10 w-full md:w-auto pt-2 md:pt-0">
                <x-enterprise.button :route="route('admin.network.odps.show', $odp)" variant="secondary" size="lg" class="flex-1 md:flex-none !rounded-2xl !py-4 shadow-sm uppercase tracking-widest text-[10px] font-black">
                    <i data-lucide="chevron-left" class="w-4 h-4 mr-2"></i> Kembali
                </x-enterprise.button>
            </div>
        </div>

        <form action="{{ route('admin.network.odps.update', $odp) }}" method="POST" id="odpForm" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Data Console (Left) -->
                <div class="lg:col-span-5 space-y-6 md:space-y-8 order-1">
                    <x-enterprise.premium-card class="!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-8 md:p-12 space-y-8">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                <i data-lucide="cpu" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-[0.2em] leading-none">Technical Parameters</h3>
                        </div>

                        <x-enterprise.form-group label="NAMA IDENTITAS ODP" name="name">
                            <x-enterprise.input name="name" required placeholder="CONTOH: ODP-PUSAT-01" :value="old('name', $odp->name)" class="!rounded-2xl !py-4 font-headings font-black uppercase text-saas-text-heading" />
                        </x-enterprise.form-group>

                        <div class="grid grid-cols-2 gap-6">
                            <x-enterprise.form-group label="KODE NODE" name="code">
                                <x-enterprise.input name="code" required placeholder="ODP-XXX" :value="old('code', $odp->code)" class="!rounded-2xl !py-4 font-geist font-black text-brand-indigo uppercase tabular-nums" />
                            </x-enterprise.form-group>
                            <x-enterprise.form-group label="KAPASITAS PORT" name="capacity">
                                <x-enterprise.input type="number" name="capacity" required :value="old('capacity', $odp->capacity)" min="1" class="!rounded-2xl !py-4 font-geist font-black text-saas-text-heading tabular-nums" />
                            </x-enterprise.form-group>
                        </div>

                        <x-enterprise.form-group label="STATUS OPERASIONAL" name="status">
                            <div class="relative">
                                <select name="status" required class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-[13px] font-headings font-black text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm">
                                    <option value="active" {{ old('status', $odp->status) == 'active' ? 'selected' : '' }}>NODE_OPERATIONAL (ACTIVE)</option>
                                    <option value="maintenance" {{ old('status', $odp->status) == 'maintenance' ? 'selected' : '' }}>IN_MAINTENANCE (LOCK)</option>
                                    <option value="full" {{ old('status', $odp->status) == 'full' ? 'selected' : '' }}>CAPACITY_SATURATED (FULL)</option>
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                            </div>
                        </x-enterprise.form-group>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-enterprise.form-group label="TANGGAL INSTALASI" name="installation_date">
                                <x-enterprise.input type="date" name="installation_date" :value="old('installation_date', $odp->installation_date?->format('Y-m-d'))" class="!rounded-2xl !py-4 font-geist font-bold tabular-nums" />
                            </x-enterprise.form-group>
                            <div class="flex items-center pt-8">
                                <div class="px-6 py-3 bg-brand-indigo/[0.02] border border-brand-indigo/10 rounded-[1.5rem] w-full group hover:bg-brand-indigo/5 transition-all">
                                     <p class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest leading-none mb-1">Ports Connected</p>
                                     <p class="text-[16px] font-geist font-black text-brand-indigo tabular-nums leading-none">{{ $odp->used_ports ?? 0 }} Assets</p>
                                </div>
                            </div>
                        </div>

                        <x-enterprise.form-group label="CATATAN AUDIT INFRASTRUKTUR" name="notes">
                            <textarea name="notes" rows="4" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-5 text-[13px] font-geist font-medium text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all resize-none shadow-sm uppercase placeholder:opacity-50" placeholder="INTERNAL AUDIT NOTES...">{{ old('notes', $odp->notes) }}</textarea>
                        </x-enterprise.form-group>
                    </x-enterprise.premium-card>
                </div>

                <!-- GIS Console (Right) -->
                <div class="lg:col-span-7 space-y-6 md:space-y-8 order-2">
                    <x-enterprise.premium-card class="!bg-white !border-white/40 !rounded-[2.5rem] md:!rounded-[3rem] shadow-xl p-2 relative group/map overflow-hidden min-h-[500px]">
                        
                        <!-- NEW: Universal Search Hub Overlay -->
                        <div class="search-hub-container flex flex-col items-center">
                            <div class="relative w-full max-w-lg mx-4">
                                <input type="text" id="addressSearch" placeholder="Cari alamat lengkap..." class="search-hub-input" autocomplete="off">
                                <i data-lucide="search" class="search-icon w-5 h-5"></i>
                                <div id="searchLoader" class="search-hub-loading hidden">
                                    <div class="w-4 h-4 border-2 border-brand-indigo/30 border-t-brand-indigo rounded-full animate-spin"></div>
                                </div>
                            </div>
                            <!-- Search Tips Layout -->
                            <div class="mt-2.5 flex items-center gap-2 px-4 py-1.5 bg-white/80 backdrop-blur-sm rounded-full border border-slate-200 shadow-sm animate-in fade-in slide-in-from-top-2 duration-500">
                                <i data-lucide="info" class="w-3.5 h-3.5 text-brand-indigo"></i>
                                <p class="text-[10px] font-headings font-bold text-slate-500 tracking-wide uppercase">Ketik alamat spesifik, lalu tekan <kbd class="px-1.5 py-0.5 ml-1 bg-slate-100 border border-slate-300 rounded text-[9px] text-slate-600 font-sans shadow-sm pointer-events-none">Enter</kbd></p>
                            </div>
                        </div>

                        <div id="map"></div>
                        
                        <!-- Technical Coords Footer (Universal Responsive) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 md:p-10 border-t border-slate-50">
                            <div class="space-y-6">
                                 <div class="flex items-center gap-3">
                                    <i data-lucide="map-pinned" class="w-4 h-4 text-warning-amber"></i>
                                    <h4 class="text-[11px] font-headings font-black text-saas-text-heading uppercase tracking-widest">Geo-Recalibration Matrix</h4>
                                </div>
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="space-y-1">
                                        <span class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest">Latitude</span>
                                        <input type="text" name="latitude" id="latitude" required readonly :value="old('latitude', $odp->latitude)" class="w-full bg-transparent border-none p-0 text-[14px] font-geist font-black text-warning-amber tabular-nums focus:ring-0">
                                    </div>
                                    <div class="space-y-1">
                                        <span class="text-[9px] font-headings font-black text-slate-300 uppercase tracking-widest">Longitude</span>
                                        <input type="text" name="longitude" id="longitude" required readonly :value="old('longitude', $odp->longitude)" class="w-full bg-transparent border-none p-0 text-[14px] font-geist font-black text-warning-amber tabular-nums focus:ring-0">
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-end justify-end">
                                <x-enterprise.button type="button" variant="brand" size="lg" class="w-full !rounded-2xl !py-6 shadow-layered-indigo font-black uppercase tracking-[0.2em] text-[11px]" onclick="submitODP(this)">
                                    COMMIT SITE CALIBRATION <i data-lucide="refresh-cw" class="w-4 h-4 ml-3"></i>
                                </x-enterprise.button>
                            </div>
                        </div>
                    </x-enterprise.premium-card>

                    <!-- Risk Disclaimer -->
                    <div class="p-8 bg-warning-amber/[0.03] border border-dashed border-warning-amber/20 rounded-[2.5rem] flex items-center gap-6 group hover:bg-warning-amber/[0.05] transition-all">
                        <div class="w-14 h-14 bg-white border border-warning-amber/10 rounded-2xl flex items-center justify-center text-warning-amber shadow-sm shrink-0 group-hover:scale-110 transition-transform">
                            <i data-lucide="shield-alert" class="w-7 h-7"></i>
                        </div>
                        <p class="text-[11px] font-headings font-black text-warning-amber uppercase tracking-widest leading-relaxed">
                            Site Recalibration Warning: Perubahan koordinat akan menggeser posisi fisik pada peta operasional lapangan. Kapasitas port tidak boleh dikurangi di bawah jumlah aset aktif saat ini.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
    document.addEventListener('turbo:load', function() {
        const mapEl = document.getElementById('map');
        if(!mapEl) return;

        const oldLat = {{ old('latitude', $odp->latitude ?? '-6.2088') }};
        const oldLng = {{ old('longitude', $odp->longitude ?? '106.8456') }};
        const defaultCenter = [oldLat, oldLng]; 
        
        // Initialize Map
        const map = L.map('map', {
            zoomControl: false,
            attributionControl: false
        }).setView(defaultCenter, 17);
        
        // Google Hybrid Satellite
        L.tileLayer('http://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 22,
            subdomains:['mt0','mt1','mt2','mt3']
        }).addTo(map);

        setTimeout(() => map.invalidateSize(), 500);

        // ODP Edit Marker (Amber Matrix)
        let odpIcon = L.divIcon({
            className: 'custom-odp-marker',
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });
        
        let odpMarker = L.marker(defaultCenter, {
            icon: odpIcon,
            draggable: true,
            zIndexOffset: 1000
        }).addTo(map);

        const inputLat = document.getElementById('latitude');
        const inputLng = document.getElementById('longitude');

        function updateCoords(latlng) {
            inputLat.value = latlng.lat.toFixed(8);
            inputLng.value = latlng.lng.toFixed(8);
        }

        odpMarker.on('dragend', function() { updateCoords(odpMarker.getLatLng()); });
        map.on('click', function(e) { odpMarker.setLatLng(e.latlng); updateCoords(e.latlng); });

        // Search Engine Integration (Strict direct fetch)
        const searchInput = document.getElementById('addressSearch');
        const searchLoader = document.getElementById('searchLoader');

        const executeSearch = async (query) => {
            if (!query || query.length < 3) return;

            searchLoader.classList.remove('hidden');
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`);
                const results = await response.json();
                
                searchLoader.classList.add('hidden');
                
                if(results && results.length > 0) {
                    const top = results[0];
                    const latlng = [parseFloat(top.lat), parseFloat(top.lon)];
                    
                    if (top.boundingbox) {
                        const bbox = [
                            [parseFloat(top.boundingbox[0]), parseFloat(top.boundingbox[2])],
                            [parseFloat(top.boundingbox[1]), parseFloat(top.boundingbox[3])]
                        ];
                        map.fitBounds(bbox, { padding: [50, 50], maxZoom: 18 });
                    } else {
                        map.flyTo(latlng, 18, { duration: 1.5 });
                    }
                    
                    odpMarker.setLatLng(latlng);
                    updateCoords({lat: latlng[0], lng: latlng[1]});
                    searchInput.value = top.display_name;
                    
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { title: 'LOKASI DITEMUKAN', message: 'Alamat terdeteksi secara presisi.', type: 'success' }
                    }));
                } else {
                     window.dispatchEvent(new CustomEvent('toast', {
                        detail: { title: 'LOKASI TIDAK DITEMUKAN', message: 'Coba alamat yang lebih spesifik.', type: 'error' }
                    }));
                }
            } catch (error) {
                console.error('GIS Error:', error);
                searchLoader.classList.add('hidden');
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { title: 'GIS_CONNECTION_ERROR', message: 'Gagal menghubungi server pemetaan.', type: 'error' }
                }));
            }
        };

        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                executeSearch(searchInput.value);
            }
        });

        // Close results on outside click
        document.addEventListener('click', (e) => {
            if(!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });

        L.control.zoom({ position: 'bottomleft' }).addTo(map);
        lucide.createIcons();
    });

    function submitODP(btn) {
        btn.disabled = true;
        btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> SYNCHRONIZING...';
        btn.classList.add('opacity-80', 'cursor-wait');
        document.getElementById('odpForm').submit();
    }
</script>
@endpush
@endsection
