@extends('layouts.enterprise.admin')

@section('title', 'Subscribers')
@section('page-title-prefix', 'Subscriber')
@section('page-title-suffix', 'Management')
@section('full-height', true)

@section('topbar-stats')
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-success-emerald shadow-[0_0_8px_rgba(16,185,129,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">{{ __('messages.active') }}:</span>
            <span class="text-[11px] font-geist-mono font-bold text-blue-600 leading-none">{{ $stats['active'] }}</span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-danger-rose shadow-[0_0_8px_rgba(244,63,94,0.4)]"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">{{ __('messages.suspended') }}:</span>
            <span class="text-[11px] font-geist-mono font-bold text-danger-rose leading-none">{{ $stats['suspended'] }}</span>
        </div>
        <div class="flex items-center gap-2 border-l border-slate-200 pl-6 h-4">
            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">{{ __('messages.inactive') }}:</span>
            <span class="text-[11px] font-geist-mono font-bold text-slate-600 leading-none">{{ $stats['inactive'] }}</span>
        </div>
    </div>
@endsection

@section('topbar-actions')
    <x-enterprise.button route="admin.customers.create" variant="primary" size="sm" class="shadow-glow-indigo px-6 h-9">
        <i data-lucide="user-plus" class="w-3.5 h-3.5 mr-2"></i> {{ __('messages.provision_node') }}
    </x-enterprise.button>
@endsection

@section('content')
<!-- 1. Single-Row High-Density Filter Bar -->
<div class="px-8 py-3 bg-white/40 border-b border-slate-200 backdrop-blur-md z-12">
    <form method="GET" action="{{ route('admin.customers.index') }}" id="filterForm" class="flex items-center gap-3">
        <div class="flex-1 min-w-[300px] relative group">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-blue-600 transition-all"></i>
            <input type="text" name="search" id="searchInput" value="{{ request('search') }}" 
                   placeholder="{{ __('messages.search_subscribers') }}" 
                   class="w-full bg-slate-100/60 border border-slate-200/80 rounded-xl pl-10 pr-16 py-2.5 text-[12px] font-geist font-bold text-saas-text-heading placeholder-slate-400 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/5 transition-all outline-none">
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[9px] font-black text-slate-300 font-headings uppercase tracking-tighter opacity-0 group-focus-within:opacity-100 transition-all">ENTER ↵</span>
        </div>

        <div class="relative w-40">
            <select name="status" onchange="submitFilter()" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-xl px-4 py-2.5 text-[11px] font-headings font-black text-saas-text-heading focus:bg-white focus:border-blue-600 transition-all outline-none appearance-none cursor-pointer uppercase tracking-tighter">
                <option value="">{{ __('messages.all_status') }}</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('messages.online_prime') }}</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('messages.offline_idle') }}</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>{{ __('messages.suspended') }}</option>
            </select>
            <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"></i>
        </div>

        <div class="relative w-32">
            <select name="per_page" onchange="submitFilter()" class="w-full bg-slate-100/60 border border-slate-200/80 rounded-xl px-4 py-2.5 text-[11px] font-headings font-black text-blue-600 focus:bg-white focus:border-blue-600 transition-all outline-none appearance-none cursor-pointer uppercase tracking-tighter font-geist-mono">
                @foreach([20, 50, 100] as $size)
                    <option value="{{ $size }}" {{ request('per_page', 20) == $size ? 'selected' : '' }}>{{ $size }} {{ __('messages.rows') }}</option>
                @endforeach
            </select>
            <i data-lucide="layers" class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-blue-600/40 pointer-events-none"></i>
        </div>

        <a href="{{ route('admin.customers.index') }}" class="h-10 px-4 text-slate-400 hover:text-danger-rose bg-white border border-slate-200 rounded-xl flex items-center justify-center transition-all hover:bg-danger-rose/5" title="{{ __('messages.reset_grid_data') }}">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
        </a>
        
        <input type="hidden" name="sort" value="{{ request('sort') }}">
        <input type="hidden" name="direction" value="{{ request('direction') }}">
    </form>
</div>

<!-- 2. Technical Data Grid -->
<div class="flex-1 overflow-hidden flex flex-col px-8 pb-4 pt-4 min-h-0 relative" id="tableContainer">
    <div id="tableOverlay" class="absolute inset-0 bg-white/60 backdrop-blur-[2px] z-40 flex items-center justify-center hidden">
        <div class="w-12 h-12 border-[4px] border-brand-indigo/10 border-t-brand-indigo rounded-full animate-spin"></div>
    </div>

    <div id="gridWrapper" class="flex-1 flex flex-col overflow-hidden">
        <x-enterprise.data-table 
            :headers="[
                'name' => __('messages.subscriber_identity'),
                'username' => __('messages.credential_id') . ' / ODP',
                'package_id' => __('messages.subscriber_service'),
                'status' => __('messages.subscriber_status'),
                'join_date' => __('messages.subscriber_join'),
                ['label' => __('messages.actions'), 'align' => 'right']
            ]" 
            density="compact" 
            sticky="true"
        >
            @forelse($customers as $customer)
                <tr class="group hover:bg-slate-50 transition-all duration-200 border-b border-slate-200/80 last:border-0 cursor-pointer" onclick="window.location='{{ route('admin.customers.show', $customer) }}'">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-4">
                            <div class="shrink-0 relative">
                                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center border border-slate-200 overflow-hidden group-hover:border-brand-indigo transition-all shadow-sm">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=f1f5f9&color=4f46e5&size=100&bold=true" class="w-full h-full object-cover rounded-lg">
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-{{ $customer->status === 'active' ? 'emerald' : 'slate' }}-500 border-2 border-white rounded-full"></div>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[12px] font-headings font-black text-saas-text-heading leading-tight uppercase truncate group-hover:text-brand-indigo transition-colors">{{ $customer->name }}</p>
                                <p class="text-[10px] font-geist-mono font-bold text-slate-500 tracking-tighter uppercase leading-none mt-1">{{ $customer->phone }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-geist-mono font-bold text-saas-text-heading group-hover:text-brand-indigo transition-colors tracking-tighter uppercase leading-none">{{ $customer->username ?? 'UNSET' }}</span>
                            @if($customer->cableRoutes && $customer->cableRoutes->isNotEmpty())
                                @php $route = $customer->cableRoutes->first(); @endphp
                                <span class="text-[9px] font-geist-mono font-bold text-brand-indigo/60 uppercase tracking-widest leading-none mt-1">
                                    {{ $route->odp->code ?? 'N/A' }} / P{{ $route->port_number }}
                                </span>
                            @else
                                <span class="text-[9px] font-geist-mono font-bold text-slate-300 uppercase tracking-widest leading-none mt-1">No Route</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-headings font-black text-saas-text-heading tracking-tight uppercase leading-none">{{ $customer->package->name ?? 'No Plan' }}</span>
                            <span class="text-[10px] font-geist-mono font-bold text-slate-500 uppercase leading-none mt-1">{{ $customer->package->speed_limit ?? '---' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-3">
                            <x-enterprise.badge :variant="$customer->status === 'active' ? 'success' : ($customer->status === 'suspended' ? 'danger' : 'secondary')" size="sm" class="font-black uppercase tracking-widest text-[9px] px-2.5 py-1 border-slate-200">
                                {{ __('messages.stat_' . $customer->status) }}
                            </x-enterprise.badge>
                            @if($customer->username)
                            <button onclick="event.stopPropagation(); openWanModal('{{ $customer->id }}', '{{ addslashes($customer->name) }}', '{{ $customer->username }}')" 
                                    class="p-1.5 bg-brand-indigo/5 hover:bg-brand-indigo/10 text-brand-indigo rounded-lg border border-brand-indigo/20 transition-all group/wan relative"
                                    title="{{ __('messages.modal_wan_title') }}">
                                <i data-lucide="router" class="w-3.5 h-3.5 animate-pulse pointer-events-none"></i>
                                <span class="absolute -top-1 -right-1 w-2 h-2 bg-brand-indigo rounded-full animate-ping opacity-75 pointer-events-none"></span>
                            </button>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-3">
                         <span class="text-[11px] font-geist-mono font-bold text-slate-600 leading-none">
                            {{ $customer->join_date ? $customer->join_date->format('d/m/Y') : '---' }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-right pr-6">
                        <div class="flex items-center justify-end gap-2" onclick="event.stopPropagation()">
                            <button onclick="event.stopPropagation(); showSecret('{{ addslashes($customer->name) }}', '{{ $customer->username }}', '{{ $customer->portal_pin }}', '{{ $customer->pppoe_username }}', '{{ $customer->pppoe_password }}')" 
                                    class="w-8 h-8 bg-white hover:bg-slate-900 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-slate-900 shadow-sm"
                                    title="{{ __('messages.modal_vault_title') }}">
                                <i data-lucide="key-round" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </button>
                            <button onclick="event.stopPropagation(); window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Syncing Data...', type: 'info' } }));" 
                                    class="w-8 h-8 bg-white hover:bg-blue-600 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-blue-600 shadow-sm"
                                    title="{{ __('messages.nav_integrations') }}">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </button>
                            <a href="{{ route('admin.customers.edit', $customer) }}" onclick="event.stopPropagation()" class="w-8 h-8 bg-white hover:bg-brand-indigo text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-brand-indigo shadow-sm"
                               title="{{ __('messages.edit') }}">
                                <i data-lucide="user-cog" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </a>
                            <a href="{{ route('admin.customers.show', $customer) }}" onclick="event.stopPropagation()" class="w-8 h-8 bg-white hover:bg-success-emerald text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-all border border-slate-200 hover:border-success-emerald shadow-sm"
                               title="{{ __('messages.subscriber_identity') }}">
                                <i data-lucide="activity" class="w-3.5 h-3.5 pointer-events-none"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-10 py-32 text-center bg-white">
                        <div class="w-20 h-20 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="users-2" class="w-10 h-10 text-slate-200"></i>
                        </div>
                        <h3 class="text-sm font-headings font-black text-slate-600 uppercase tracking-widest">No subscribers found.</h3>
                    </td>
                </tr>
            @endforelse
        </x-enterprise.data-table>

        <!-- 3. Global Pagination Hub -->
        <div class="mt-4 px-4 shrink-0 pb-8 h-12" id="paginationWrapper">
            {{ $customers->appends(request()->query())->links() }}
        </div>
    </div>
</div>

@push('modals')
<!-- 1. Vault Gateway (Unified) -->
<x-enterprise.tactical-modal id="secret-modal" title="{{ __('messages.modal_vault_title') }}" icon="key-round">
    <x-slot name="header">
        <p id="secretCustName" class="text-[10px] font-headings font-bold text-slate-400 uppercase tracking-widest truncate px-4"></p>
    </x-slot>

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
</x-enterprise.tactical-modal>

<!-- 2. WAN Diagnostic (Unified) -->
<x-enterprise.tactical-modal id="wan-modal" title="{{ __('messages.modal_wan_title') }}" icon="satellite" maxWidth="sm">
    <x-slot name="header">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-relaxed px-4">
            {{ __('messages.modal_wan_executing') }} <br>
            <span id="wanCustomerName" class="text-saas-text-heading block mt-2 text-sm font-headings font-black"></span>
            <span id="wanCustomerUid" class="text-brand-indigo font-geist-mono uppercase"></span>
        </p>
    </x-slot>

    <input type="hidden" id="wanCustomerId">
    <div id="pingResult" class="hidden p-6 rounded-2xl font-geist-mono text-xs font-bold transition-all border border-transparent"></div>

    <x-slot name="footer">
        <button id="btnTestPing" onclick="triggerPingTest()" class="w-full py-5 bg-brand-indigo text-white rounded-2xl text-[10px] font-headings font-black uppercase tracking-widest shadow-glow-indigo flex items-center justify-center transition-all active:scale-95">
            {{ __('messages.btn_initiate_ping') }}
        </button>
    </x-slot>
</x-enterprise.tactical-modal>
@endpush

@push('scripts')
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
        loadTable(`{{ route('admin.customers.index') }}?${params.toString()}`);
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
@endpush
@endsection
