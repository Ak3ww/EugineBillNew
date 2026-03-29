@extends('layouts.enterprise.admin')

@section('page-title', __('messages.btn_edit_profile'))
@section('title', __('messages.edit') . ': ' . $customer->name)

@section('topbar-stats')
    <x-enterprise.back-button :href="route('admin.customers.show', $customer)" />
@endsection

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <x-enterprise.button :href="route('admin.customers.show', $customer)" variant="secondary" size="sm" class="px-6 border-slate-200 text-slate-400">
            {{ __('messages.cancel') }}
        </x-enterprise.button>
        <x-enterprise.button form="editForm" type="submit" variant="brand" size="sm" class="px-6 shadow-glow-indigo">
            <i data-lucide="save" class="w-4 h-4 mr-2"></i> {{ __('messages.save') }}
        </x-enterprise.button>
    </div>
@endsection

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
<style>
    #map { height: 480px; width: 100%; border-radius: 2rem; z-index: 10; border: 1px solid #e2e8f0; }
    .odp-popup { font-family: 'Geist Sans', sans-serif; background: white; color: #020617; border: none; }
    .leaflet-popup-content-wrapper { background: white; color: #020617; border: 1px solid #e2e8f0; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .leaflet-popup-tip { background: white; }
    .custom-customer-icon div { box-shadow: 0 0 15px rgba(239, 68, 68, 0.4); }
    .custom-odp-icon div { box-shadow: 0 0 10px rgba(245, 158, 11, 0.3); }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-700 pb-20">
    

    <form action="{{ route('admin.customers.update', $customer) }}" method="POST" id="editForm" class="grid grid-cols-1 xl:grid-cols-12 gap-8">
        @csrf
        @method('PUT')
        
        <!-- Left Column: Identity & Billing -->
        <div class="xl:col-span-4 space-y-8">
            
            <!-- Identity Section -->
            <x-enterprise.premium-card>
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-11 h-11 rounded-2xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                        <i data-lucide="user-cog" class="w-5 h-5" style="stroke-width: 1.5"></i>
                    </div>
                    <div class="space-y-0.5">
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">{{ __('messages.form_identity_title') }}</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">{{ __('messages.form_identity_subtitle') }}</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <x-enterprise.form-group label="{{ __('messages.form_fullname') }}" name="name">
                        <x-enterprise.input name="name" :value="old('name', $customer->name)" required />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Username" name="username">
                        <x-enterprise.input name="username" :value="old('username', $customer->username)" />
                    </x-enterprise.form-group>

                    <div class="grid grid-cols-2 gap-4">
                        <x-enterprise.form-group label="{{ __('messages.form_phone') }}" name="phone">
                            <x-enterprise.input name="phone" :value="old('phone', $customer->phone)" />
                        </x-enterprise.form-group>
                        <x-enterprise.form-group label="{{ __('messages.form_email') }}" name="email">
                            <x-enterprise.input type="email" name="email" :value="old('email', $customer->email)" />
                        </x-enterprise.form-group>
                    </div>

                    <x-enterprise.textarea 
                        label="{{ __('messages.form_address') }}" 
                        name="address" 
                        :value="old('address', $customer->address)" 
                        placeholder="Apartment, Street, Block..." 
                    />

                    <x-enterprise.form-group label="{{ __('messages.subscriber_status') }}" name="status">
                        <div class="relative">
                            <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-brand-indigo/20 focus:border-brand-indigo outline-none transition-all appearance-none shadow-sm/soft">
                                <option value="active" {{ old('status', $customer->status) === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                                <option value="inactive" {{ old('status', $customer->status) === 'inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                                <option value="suspended" {{ old('status', $customer->status) === 'suspended' ? 'selected' : '' }}>{{ __('messages.suspended') }}</option>
                            </select>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <i data-lucide="activity" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </x-enterprise.form-group>
                </div>
            </x-enterprise.premium-card>

            <!-- Billing Section -->
            <x-enterprise.premium-card>
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-11 h-11 rounded-2xl bg-success-emerald/5 flex items-center justify-center border border-success-emerald/10 text-success-emerald">
                        <i data-lucide="wallet-cards" class="w-5 h-5" style="stroke-width: 1.5"></i>
                    </div>
                    <div class="space-y-0.5">
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">{{ __('messages.form_billing_title') }}</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">{{ __('messages.form_billing_subtitle') }}</p>
                    </div>
                </div>

                <x-enterprise.form-group label="Package Assignment" name="package_id">
                    <div class="relative">
                        <select name="package_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-success-emerald/20 focus:border-success-emerald outline-none transition-all appearance-none shadow-sm/soft">
                            <option value="">No Active Package</option>
                            @foreach($packages as $package)
                                <option value="{{ $package->id }}" {{ old('package_id', $customer->package_id) == $package->id ? 'selected' : '' }}>
                                    {{ $package->name }} (Rp {{ number_format($package->price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                            <i data-lucide="tags" class="w-4 h-4"></i>
                        </div>
                    </div>
                </x-enterprise.form-group>
            </x-enterprise.premium-card>
        </div>

        <!-- Center Column: Edge Configuration -->
        <div class="xl:col-span-4 space-y-8">
            <x-enterprise.premium-card class="h-full flex flex-col group overflow-hidden">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-11 h-11 rounded-2xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                        <i data-lucide="ethernet" class="w-5 h-5" style="stroke-width: 1.5"></i>
                    </div>
                    <div class="space-y-0.5">
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">{{ __('messages.form_network_title') }}</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">{{ __('messages.form_network_subtitle') }}</p>
                    </div>
                </div>

                <div class="p-5 bg-brand-indigo/[0.03] rounded-3xl border border-brand-indigo/5 mb-8">
                    <div class="flex gap-3">
                        <i data-lucide="shield-check" class="w-4 h-4 text-brand-indigo shrink-0 mt-0.5"></i>
                        <p class="text-[11px] font-geist font-medium text-brand-indigo/80 leading-relaxed italic">
                            PPPoE credentials are automatically synchronized with the MikroTik NAS infrastructure upon committing updates.
                        </p>
                    </div>
                </div>

                <div class="space-y-8 relative z-10">
                    <x-enterprise.form-group label="{{ __('messages.pppoe_user') }}" name="pppoe_username">
                        <x-enterprise.input name="pppoe_username" :value="old('pppoe_username', $customer->pppoe_username)" class="font-black uppercase tracking-widest" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="{{ __('messages.pppoe_pass') }}" name="pppoe_password">
                        <x-enterprise.input name="pppoe_password" :value="old('pppoe_password', $customer->pppoe_password)" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Static Lease IP (Optional)" name="static_ip">
                        <x-enterprise.input name="static_ip" :value="old('static_ip', $customer->static_ip)" class="font-mono text-brand-indigo" placeholder="e.g. 10.10.10.10" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="Hardware MAC Address" name="mac_address">
                        <x-enterprise.input name="mac_address" :value="old('mac_address', $customer->mac_address)" class="font-mono uppercase" placeholder="XX:XX:XX:XX:XX:XX" />
                    </x-enterprise.form-group>
                </div>

                <div class="mt-auto pt-8 border-t border-slate-100 flex items-center justify-center gap-2 grayscale opacity-40 italic">
                    <i data-lucide="cpu" class="w-3.5 h-3.5"></i>
                    <p class="text-[9px] font-outfit font-bold text-slate-500 uppercase tracking-widest">
                        Provisioning logic: active session re-coupling enabled.
                    </p>
                </div>
            </x-enterprise.premium-card>
        </div>

        <!-- Right Column: GIS Hub -->
        <div class="xl:col-span-4 space-y-8">
            <x-enterprise.premium-card class="h-full flex flex-col group overflow-hidden">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-11 h-11 rounded-2xl bg-warning-amber/5 flex items-center justify-center border border-warning-amber/10 text-warning-amber">
                        <i data-lucide="map-pin" class="w-5 h-5" style="stroke-width: 1.5"></i>
                    </div>
                    <div class="space-y-0.5">
                        <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">{{ __('messages.gis_title') }}</h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic leading-none">{{ __('messages.gis_subtitle') }}</p>
                    </div>
                </div>

                <div class="space-y-6 flex-1">
                    <x-enterprise.form-group label="{{ __('messages.gis_odp') }}" name="odp_id">
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <select name="odp_id" id="odp_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-2 focus:ring-warning-amber/20 focus:border-warning-amber outline-none appearance-none transition-all shadow-sm/soft">
                                    <option value="">-- Manual/Wireless Link --</option>
                                    @foreach($odps as $o)
                                        <option value="{{ $o->id }}" data-lat="{{ $o->latitude }}" data-lng="{{ $o->longitude }}" {{ (old('odp_id', $currentRoute->odp_id ?? '') == $o->id) ? 'selected' : '' }}>
                                            {{ $o->code }} / {{ \Illuminate\Support\Str::limit($o->name, 15) }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                    <i data-lucide="box" class="w-4 h-4"></i>
                                </div>
                            </div>
                            <button type="button" id="btn_fokus_odp" class="w-14 h-14 bg-warning-amber text-white rounded-2xl flex items-center justify-center hover:shadow-glow-amber transition-all shadow-sm">
                                <i data-lucide="crosshairs" class="w-6 h-6" style="stroke-width: 2"></i>
                            </button>
                        </div>
                    </x-enterprise.form-group>

                    <div id="cableInputs" class="grid grid-cols-2 gap-4">
                        <x-enterprise.form-group label="{{ __('messages.gis_port') }}" name="port_number">
                            <x-enterprise.input type="number" name="port_number" id="port_number" :value="old('port_number', $currentRoute->port_number ?? '')" placeholder="1-8" />
                        </x-enterprise.form-group>
                        <x-enterprise.form-group label="{{ __('messages.gis_cable') }}" name="cable_length">
                            <x-enterprise.input type="number" name="cable_length" id="cable_length" :value="old('cable_length', $currentRoute->cable_length ?? '')" readonly class="bg-indigo-50/50 border-indigo-100/50 text-brand-indigo font-black italic cursor-not-allowed" />
                        </x-enterprise.form-group>
                    </div>

                    <!-- Map Hub -->
                    <div class="relative rounded-[2.5rem] overflow-hidden border border-slate-200 shadow-layered h-[480px] group/map focus-within:ring-4 focus-within:ring-brand-indigo/10 transition-all">
                        <div id="map" class="absolute inset-0 z-0 grayscale-[0.3] group-hover/map:grayscale-0 transition-all duration-700"></div>
                        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-10 px-6 py-2.5 bg-white/90 backdrop-blur-md border border-slate-200 rounded-full shadow-lg">
                            <p class="text-[10px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] whitespace-nowrap flex items-center gap-2 leading-none">
                                <i data-lucide="hand" class="w-3.5 h-3.5 text-brand-indigo"></i> Relocate node coordinates via dragging
                            </p>
                        </div>
                    </div>
                </div>
            </x-enterprise.premium-card>
        </div>

        <!-- Hidden Coordinates -->
        <input type="hidden" name="latitude" id="input_lat" value="{{ old('latitude', $customer->latitude) }}">
        <input type="hidden" name="longitude" id="input_lng" value="{{ old('longitude', $customer->longitude) }}">
    </form>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
    document.addEventListener('turbo:load', function() {
        if (!document.getElementById('map')) return;

        // --- GIS LEAFLET ENGINE (LEGACY ALIGNED) ---
        const initLat = {{ $customer->latitude ?? '-6.2088' }};
        const initLng = {{ $customer->longitude ?? '106.8456' }};
        const defaultCenter = [initLat, initLng]; 
        
        const map = L.map('map', {
            zoomControl: false,
            dragging: true
        }).setView(defaultCenter, {{ $customer->latitude ? '18' : '13' }});
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '© OpenStreetMap, © CARTO',
            maxZoom: 20
        }).addTo(map);

        let customerIcon = L.divIcon({
            className: 'custom-customer-icon',
            html: "<div class='w-5 h-5 bg-brand-indigo rounded-full border-2 border-white shadow-glow-indigo'></div>",
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });
        
        let customerMarker = L.marker(defaultCenter, {
            icon: customerIcon,
            draggable: true
        }).addTo(map);

        const inputLat = document.getElementById('input_lat');
        const inputLng = document.getElementById('input_lng');
        const odpSelect = document.getElementById('odp_id');
        const cableInputs = document.getElementById('cableInputs');
        const cableLengthInput = document.getElementById('cable_length');

        const updateInputs = (latlng) => {
            if(inputLat) inputLat.value = latlng.lat.toFixed(6);
            if(inputLng) inputLng.value = latlng.lng.toFixed(6);
            recalcDistance();
        };
        
        customerMarker.on('dragend', () => updateInputs(customerMarker.getLatLng()));

        let odpIcon = L.divIcon({
            className: 'custom-odp-icon',
            html: "<div class='w-3 h-3 bg-warning-amber rounded-sm rotate-45 border border-white shadow-lg'></div>",
            iconSize: [12, 12],
            iconAnchor: [6, 6]
        });

        let odpMarkers = {};
        let activeLine = null;

        Array.from(odpSelect.options).forEach(opt => {
            if(opt.value) {
                let lat = parseFloat(opt.dataset.lat), lng = parseFloat(opt.dataset.lng);
                if(lat && lng) {
                    let m = L.marker([lat, lng], {icon: odpIcon}).addTo(map);
                    m.bindPopup(`<div class='odp-popup p-4 rounded-xl text-saas-text-heading'><p class='text-[10px] font-outfit font-extrabold uppercase tracking-widest leading-none mb-2'>ODP Node</p><p class='text-[13px] font-geist font-bold'>${opt.text}</p></div>`);
                    odpMarkers[opt.value] = m;
                }
            }
        });

        if(Object.keys(odpMarkers).length > 0) {
            let group = new L.featureGroup(Object.values(odpMarkers));
            // Only fit bounds if we have ODPs, else stick to customer location
            map.fitBounds(group.getBounds().pad(0.3));
        }

        const recalcDistance = () => {
            let selOpt = odpSelect.options[odpSelect.selectedIndex];
            if(!selOpt?.value || !selOpt.dataset.lat) {
                if(activeLine) map.removeLayer(activeLine);
                activeLine = null;
                return;
            }
            
            let odpLL = L.latLng(parseFloat(selOpt.dataset.lat), parseFloat(selOpt.dataset.lng));
            let custLL = customerMarker.getLatLng();
            
            if(activeLine) map.removeLayer(activeLine);
            activeLine = L.polyline([odpLL, custLL], {color: '#4f46e5', weight: 4, dashArray: '8, 12', opacity: 0.5}).addTo(map);

            let dist = odpLL.distanceTo(custLL);
            cableLengthInput.value = Math.ceil(dist * 1.15); 
        };

        odpSelect.addEventListener('change', function() {
            let selOpt = this.options[this.selectedIndex];
            if(this.value && selOpt.dataset.lat) {
                let target = L.latLng(parseFloat(selOpt.dataset.lat), parseFloat(selOpt.dataset.lng));
                map.setView(target, 18);
                recalcDistance();
            } else {
                recalcDistance();
            }
        });

        document.getElementById('btn_fokus_odp').addEventListener('click', () => {
            odpSelect.dispatchEvent(new Event('change'));
        });

        // Initialize display
        recalcDistance();
        
        setTimeout(() => map.invalidateSize(), 500);

        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
@endpush
@endsection
