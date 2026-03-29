@extends('layouts.enterprise.admin')

@section('title', 'Subscriber Credentials')
@section('page-title', 'RADIUS Authentication')

@section('admin-content')
<div class="space-y-10 animate-in pb-20">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-extrabold text-white tracking-tighter uppercase italic">Authentication</h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] italic leading-loose">User login credentials for network access.</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.radius.index', ['tab' => 'users']) }}" class="px-6 py-4 bg-white/5 border border-white/10 text-slate-400 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:border-signal-blue hover:text-signal-blue transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4 inline-block mr-2"></i> Back to Radius
            </a>
            <button onclick="document.getElementById('addUserModalOverlay').classList.remove('hidden')" class="px-8 py-4 bg-white text-obsidian rounded-2xl text-[9px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all flex items-center gap-2">
                <i data-lucide="shield-plus" class="w-4 h-4"></i> Add Credential
            </button>
        </div>
    </div>

    <!-- User Table -->
    <x-enterprise.data-table :headers="['Username', 'Encryption', 'Actions']">
        @forelse($users as $user)
        <tr class="group hover:bg-white/5 transition-colors border-b border-white/5 last:border-0">
            <td class="px-8 py-6">
                <div class="flex flex-col">
                    <span class="text-xs font-black font-mono text-white tracking-tighter uppercase italic">{{ $user->username }}</span>
                    <span class="text-[8px] font-black text-slate-600 uppercase tracking-[0.2em] mt-1 opacity-50">User Identifier</span>
                </div>
            </td>
            <td class="px-8 py-6">
                <span class="px-4 py-2 bg-obsidian border border-success-emerald/20 rounded-xl text-[8px] font-black text-success-emerald uppercase tracking-widest">Standard MD5</span>
            </td>
            <td class="px-8 py-6">
                <div class="flex items-center gap-4 opacity-40 group-hover:opacity-100 transition-all duration-300">
                    <a href="{{ route('admin.radius.history', $user->username) }}" class="p-3 bg-white/5 hover:bg-white hover:text-obsidian rounded-xl text-slate-400 transition-all shadow-lg" title="Login History">
                        <i data-lucide="clock-rewind" class="w-4 h-4"></i>
                    </a>
                    <form action="{{ route('admin.radius.suspend') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <button type="submit" class="p-3 bg-white/5 hover:bg-orange-500 hover:text-white rounded-xl text-slate-400 transition-all shadow-lg" title="Suspend Account">
                            <i data-lucide="pause-circle" class="w-4 h-4"></i>
                        </button>
                    </form>
                    <form action="{{ route('admin.radius.users.delete') }}" method="POST" class="inline" onsubmit="return confirm('Delete this credential?')">
                        @csrf @method('DELETE')
                        <input type="hidden" name="username" value="{{ $user->username }}">
                        <button type="submit" class="p-3 bg-white/5 hover:bg-danger-rose hover:text-white rounded-xl text-slate-400 transition-all shadow-lg" title="Delete">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <!-- Handled by component -->
        @endforelse
    </x-enterprise.data-table>

    <div class="mt-8">
        {{ $users->links() }}
    </div>
</div>

<!-- Add User Modal Layer -->
<div id="addUserModalOverlay" class="fixed inset-0 z-[5000] hidden animate-in fade-in duration-300">
    <div class="absolute inset-0 bg-obsidian/95 backdrop-blur-xl" onclick="document.getElementById('addUserModalOverlay').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg px-6">
        <div class="bg-surface-deep rounded-[4rem] border border-white/10 shadow-2xl overflow-hidden scale-in">
            <div class="p-12 border-b border-white/5 bg-obsidian/60">
                <h3 class="text-2xl font-black text-white tracking-tighter uppercase italic">Add New Credential</h3>
                <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mt-2 italic flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-signal-blue rounded-full"></span> Create new subscriber login.
                </p>
            </div>
            <div class="p-12 space-y-8">
                <form action="{{ route('admin.radius.users.store') }}" method="POST" class="space-y-8">
                    @csrf
                    <x-enterprise.form-group label="Username" icon="user">
                        <x-enterprise.input name="username" required placeholder="example_user" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="Password" icon="lock">
                        <x-enterprise.input type="password" name="password" required placeholder="••••••••" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="Bandwidth Profile" icon="layers">
                        <x-enterprise.input name="groupname" placeholder="PPPOE_PROFILE" />
                    </x-enterprise.form-group>
                    
                    <div class="flex gap-4 pt-6">
                        <button type="button" onclick="document.getElementById('addUserModalOverlay').classList.add('hidden')" class="flex-1 py-5 bg-white/5 hover:bg-white/10 text-slate-400 font-black text-[9px] uppercase tracking-widest rounded-2xl transition-all">Cancel</button>
                        <button type="submit" class="flex-1 py-5 bg-white text-obsidian font-black text-[9px] uppercase tracking-[0.2em] rounded-2xl transition-all hover:bg-slate-200 shadow-xl">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
