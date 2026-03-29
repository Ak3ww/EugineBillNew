@extends('layouts.enterprise.admin')

@section('title', 'Subscriber Identity Pool Architecture')
@section('page-title-prefix', 'Identity')
@section('page-title-suffix', 'Matrix')

@section('topbar-stats')
    <div class="flex items-center gap-6">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-success-emerald shadow-sm animate-pulse"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Sessions:</span>
            <span class="text-[11px] font-mono font-bold text-saas-text-heading leading-none">{{ count($onlineUsers) }}</span>
        </div>
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo"></span>
            <span class="text-[10px] font-headings font-black text-slate-500 uppercase tracking-widest leading-none">Status:</span>
            <span class="text-[11px] font-headings font-bold text-saas-text-heading leading-none uppercase tracking-tighter">{{ $enabled ? 'READY' : 'OFFLINE' }}</span>
        </div>
    </div>
@endsection

@section('content')
<div class="space-y-12 animate-in pb-20" x-data="{ activeTab: '{{ $activeTab ?? 'overview' }}' }">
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

    @if(!$enabled)
    <div class="p-10 bg-danger-rose/5 border border-danger-rose/10 rounded-[3rem] flex items-center gap-10 animate-pulse">
        <div class="w-20 h-20 rounded-3xl bg-danger-rose/10 flex items-center justify-center text-danger-rose">
            <i data-lucide="zap-off" class="w-10 h-10"></i>
        </div>
        <div class="flex-1">
            <h3 class="text-2xl font-black text-saas-text-heading uppercase tracking-tighter italic">RADIUS_SERVICE_INTERRUPTED</h3>
            <p class="text-[10px] font-headings font-bold text-slate-500 uppercase tracking-widest mt-2 leading-relaxed italic">The Radius service is currently disconnected. Users will not be able to authenticate. Re-enable in <a href="{{ route('admin.settings.integrations') }}" class="text-brand-indigo underline decoration-2 underline-offset-4 hover:text-brand-indigo/80 transition-all font-black">SYSTEM_INTEGRATIONS</a>.</p>
        </div>
    </div>
    @else
    
    <!-- Tab: Overview (Live Sessions) -->
    <div x-show="activeTab === 'overview'" x-transition class="space-y-10">
        <!-- Live Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <x-enterprise.premium-card class="border-slate-200/60 shadow-sm">
                <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest block mb-4 italic">TOTAL_ACTIVE_NODES</span>
                <div class="flex items-center gap-6">
                    <span class="text-5xl font-black text-success-emerald tracking-tighter font-mono italic">{{ count($onlineUsers) }}</span>
                    <div class="relative w-4 h-4">
                        <div class="absolute inset-0 bg-success-emerald rounded-full animate-ping opacity-25"></div>
                        <div class="relative w-4 h-4 bg-success-emerald rounded-full shadow-sm"></div>
                    </div>
                </div>
            </x-enterprise.premium-card>
        </div>

        <div class="bg-white border border-slate-200 rounded-[3rem] overflow-hidden shadow-sm">
            <x-enterprise.data-table :headers="['Username', 'Router_NAS', 'Assigned_IP', 'Uptime', 'Telemetry', 'Actions']">
                @forelse($onlineUsers as $user)
                <tr class="group hover:bg-slate-50 transition-colors border-b border-slate-100 last:border-0">
                    <td class="px-8 py-6">
                        <span class="text-[12px] font-black font-mono text-saas-text-heading tracking-tight uppercase italic">{{ $user->username }}</span>
                        <p class="text-[8px] font-headings font-black text-success-emerald uppercase tracking-widest mt-1 italic">SESSION_AUTHORIZED</p>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[11px] font-black text-slate-400 font-mono uppercase italic tracking-tighter">{{ $user->nasipaddress }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[11px] font-black text-brand-indigo font-mono uppercase italic tracking-widest">{{ $user->framedipaddress }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[11px] font-black text-slate-500 uppercase tracking-tight font-mono italic">
                            {{ \Carbon\Carbon::parse($user->acctstarttime)->diffForHumans(null, true) }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-3">
                                <i data-lucide="arrow-down" class="w-3.5 h-3.5 text-success-emerald"></i>
                                <span class="text-[11px] font-black text-saas-text-heading font-mono italic">{{ number_format($user->acctinputoctets / 1048576, 2) }} <span class="text-[8px] text-slate-400">MB</span></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i data-lucide="arrow-up" class="w-3.5 h-3.5 text-brand-indigo"></i>
                                <span class="text-[11px] font-black text-saas-text-heading font-mono italic">{{ number_format($user->acctoutputoctets / 1048576, 2) }} <span class="text-[8px] text-slate-400">MB</span></span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <form action="{{ route('admin.radius.disconnect') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="username" value="{{ $user->username }}">
                            <button type="submit" class="px-6 py-3 bg-danger-rose/5 hover:bg-danger-rose text-danger-rose hover:text-white border border-danger-rose/10 rounded-xl font-headings font-black text-[9px] uppercase tracking-widest transition-all shadow-sm active:scale-95" onclick="return confirm('Disconnect this user session?')">
                                KILL_SESSION
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <!-- Component handles empty -->
                @endforelse
            </x-enterprise.data-table>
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
            <x-enterprise.data-table :headers="['Username', 'Auth Strategy', 'Operation_Logs']">
                @if($users)
                    @forelse($users as $user)
                    <tr class="group hover:bg-slate-50 transition-colors border-b border-slate-100 last:border-0">
                        <td class="px-8 py-6">
                            <span class="text-[13px] font-black font-mono text-saas-text-heading tracking-tight uppercase italic">{{ $user->username }}</span>
                            <p class="text-[8px] font-headings font-black text-slate-400 uppercase tracking-widest mt-1 italic tracking-[0.2em] opacity-60">SYSTEM_RECORD_ID</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <span class="px-4 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-[9px] font-headings font-black text-slate-500 uppercase tracking-widest italic shadow-inner">STANDARD_AES_AUTH</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.radius.history', $user->username) }}" class="w-10 h-10 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-brand-indigo transition-all shadow-sm" title="Login Logs">
                                    <i data-lucide="scroll-text" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('admin.radius.suspend') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="username" value="{{ $user->username }}">
                                    <button type="submit" class="w-10 h-10 bg-white hover:bg-warning-amber/10 border border-slate-200 hover:border-warning-amber/30 rounded-xl flex items-center justify-center text-slate-400 hover:text-warning-amber transition-all shadow-sm" title="Suspend Account">
                                        <i data-lucide="pause-circle" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.radius.users.delete') }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this user?')">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="username" value="{{ $user->username }}">
                                    <button type="submit" class="w-10 h-10 bg-white hover:bg-danger-rose/10 border border-slate-200 hover:border-danger-rose/30 rounded-xl flex items-center justify-center text-slate-400 hover:text-danger-rose transition-all shadow-sm" title="Delete User">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <!-- Data Table handles empty -->
                    @endforelse
                @endif
    
                <x-slot name="footer">
                    @if($users && $users->hasPages())
                    <div class="p-8 border-t border-slate-100 bg-slate-50/50">
                        {{ $users->appends(['tab' => 'users'])->links('vendor.pagination.enterprise') }}
                    </div>
                    @endif
                </x-slot>
            </x-enterprise.data-table>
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
            @forelse($packages as $pkg)
                @php
                    $groupName = $pkg->mikrotik_profile;
                    $hasGroup = isset($groups[$groupName]);
                @endphp
                <div class="bg-white border {{ $hasGroup ? 'border-success-emerald/20' : 'border-slate-200' }} rounded-[3rem] p-10 shadow-sm group relative overflow-hidden h-full flex flex-col justify-between transition-all hover:border-brand-indigo/30">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-8">
                           <span class="text-[10px] font-headings font-black {{ $hasGroup ? 'text-success-emerald' : 'text-slate-400' }} uppercase tracking-[0.2em] italic">
                               <i data-lucide="cpu" class="w-3.5 h-3.5 inline-block mr-1"></i> {{ $groupName }}
                           </span>
                           @if($hasGroup)
                           <div class="flex items-center gap-2 px-3 py-1 bg-success-emerald/5 border border-success-emerald/10 rounded-full">
                               <span class="text-[8px] font-headings font-black text-success-emerald uppercase tracking-widest">SYNCED</span>
                               <i data-lucide="check" class="w-3 h-3 text-success-emerald"></i>
                           </div>
                           @endif
                        </div>
                        <h4 class="text-2xl font-black text-saas-text-heading tracking-tight uppercase mb-6 italic">{{ $pkg->name }}</h4>
                        <div class="space-y-4 border-t border-slate-100 pt-6">
                            <div class="flex items-center justify-between">
                                <span class="text-[9px] font-headings font-black text-slate-400 uppercase tracking-widest">Bandwidth</span>
                                <span class="text-lg font-black text-brand-indigo font-mono tracking-tighter">{{ $pkg->speed }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 pt-10">
                        <button onclick="_openSyncModal({{ $pkg->id }}, '{{ addslashes($pkg->name) }}', '{{ $pkg->speed }}')" 
                                class="w-full py-4 rounded-2xl font-headings font-black text-[10px] uppercase tracking-[0.2em] transition-all {{ $hasGroup ? 'bg-slate-50 border border-slate-200 text-slate-500 hover:bg-brand-indigo hover:text-white hover:border-brand-indigo' : 'bg-brand-indigo text-white shadow-glow-indigo' }}">
                            {{ $hasGroup ? 'UPDATE_SYNC' : 'COMMIT_SYNC' }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="lg:col-span-3 py-48 text-center opacity-30 italic">
                    <i data-lucide="package-search" class="w-16 h-16 mx-auto mb-6 text-slate-700"></i>
                    <p class="text-[10px] font-black uppercase tracking-[0.5em]">No Plans Found in System Registry</p>
                </div>
            @endforelse
        </div>
    </div>
    @endif
</div>

<!-- Premium Modals Layer -->
@if($enabled)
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
                <form action="{{ route('admin.radius.users.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <x-enterprise.form-group label="Username" icon="user">
                        <x-enterprise.input name="username" required placeholder="Account identity" class="bg-slate-50 uppercase font-black italic text-[11px]" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="Password" icon="lock">
                        <x-enterprise.input type="password" name="password" required placeholder="••••••••" class="bg-slate-50" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="Network Profile" icon="layers">
                        <x-enterprise.input name="groupname" placeholder="Internet profile name" class="bg-slate-50 uppercase font-headings font-bold text-[10px]" />
                    </x-enterprise.form-group>
                    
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
                <form action="{{ route('admin.radius.groups.sync') }}" method="POST">
                    @csrf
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
@endif

@push('scripts')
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
@endpush
@endsection
