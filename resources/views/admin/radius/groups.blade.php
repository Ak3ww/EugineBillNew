@extends('layouts.enterprise.admin')

@section('title', 'Policy Intelligence: RADIUS Groups')
@section('page-title', 'Bandwidth Orchestration Matrix')

@section('admin-content')
<div class="space-y-10 animate-in pb-20">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-extrabold text-white tracking-tighter uppercase italic">POLICY ENGINE</h1>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] italic leading-loose">Managing Global Bandwidth Group Attributes</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.radius.index', ['tab' => 'groups']) }}" class="px-6 py-4 bg-white/5 border border-white/10 text-slate-400 rounded-2xl text-[9px] font-black uppercase tracking-widest hover:border-signal-blue hover:text-signal-blue transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4 inline-block mr-2"></i> RETURN TO HUB
            </a>
            <button onclick="document.getElementById('addGroupModalOverlay').classList.remove('hidden')" class="px-8 py-4 bg-white text-obsidian rounded-2xl text-[9px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> NEW PROFILE
            </button>
        </div>
    </div>

    <!-- Group Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($groups as $groupname => $attributes)
        <div class="bg-surface-deep/40 border border-white/5 rounded-[3rem] p-10 hover:border-signal-blue/30 transition-all group relative overflow-hidden backdrop-blur-xl">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-black text-white tracking-tighter uppercase italic">{{ $groupname }}</h3>
                <div class="w-10 h-10 bg-white/5 rounded-2xl flex items-center justify-center text-slate-600 group-hover:text-signal-blue transition-colors">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
            </div>
            
            <div class="space-y-4">
                @foreach($attributes as $attr)
                <div class="flex justify-between items-center bg-obsidian/40 border border-white/5 p-4 rounded-2xl group/item hover:bg-obsidian transition-colors">
                    <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest group-hover/item:text-slate-400 transition-colors">{{ $attr->attribute }}</span>
                    <span class="text-[10px] font-black text-signal-blue font-mono tracking-tighter">{{ $attr->value }}</span>
                </div>
                @endforeach
            </div>

            <div class="mt-8 pt-8 border-t border-white/5 flex gap-2">
                <button class="flex-1 py-3 bg-white/5 hover:bg-danger-rose/10 hover:text-danger-rose rounded-xl text-[8px] font-black uppercase tracking-widest transition-all border border-white/5 hover:border-danger-rose/20">PURGE_POLICY</button>
            </div>
            
            <i data-lucide="activity" class="absolute -right-4 -top-4 w-24 h-24 text-white opacity-[0.02] pointer-events-none group-hover:opacity-[0.05] group-hover:scale-125 transition-all duration-700"></i>
        </div>
        @empty
        <div class="col-span-full py-40 bg-surface-deep/20 border-2 border-dashed border-white/5 rounded-[4rem] text-center">
            <i data-lucide="database-zap" class="w-16 h-16 mx-auto mb-6 text-slate-800 opacity-20"></i>
            <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.5em]">No centralized policies registered</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Add Group Modal -->
<div id="addGroupModalOverlay" class="hidden fixed inset-0 z-[5000] animate-in fade-in duration-300">
    <div class="absolute inset-0 bg-obsidian/95 backdrop-blur-xl" onclick="document.getElementById('addGroupModalOverlay').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md px-6">
        <div class="bg-surface-deep rounded-[4rem] border border-white/10 shadow-2xl overflow-hidden scale-in">
            <div class="p-12 border-b border-white/5 bg-obsidian/60">
                <h3 class="text-2xl font-black text-white tracking-tighter uppercase italic">NEW POLICY DEFINITION</h3>
                <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em] mt-2 italic leading-loose">Attaching Bandwidth Constraints to RADIUS Grouping</p>
            </div>
            <div class="p-12">
                <form action="{{ route('admin.radius.groups.store') }}" method="POST" class="space-y-8">
                    @csrf
                    <x-enterprise.form-group label="GROUP IDENTIFIER" icon="tag">
                        <x-enterprise.input name="groupname" required placeholder="e.g. ULTRA_100M" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="DOWNSTREAM LIMIT" icon="arrow-down">
                        <x-enterprise.input name="download_limit" required placeholder="e.g. 100M" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="UPSTREAM LIMIT" icon="arrow-up">
                        <x-enterprise.input name="upload_limit" required placeholder="e.g. 50M" />
                    </x-enterprise.form-group>
                    
                    <div class="flex gap-4 pt-6">
                        <button type="button" onclick="document.getElementById('addGroupModalOverlay').classList.add('hidden')" class="flex-1 py-5 bg-white/5 hover:bg-white/10 text-slate-400 font-black text-[9px] uppercase tracking-widest rounded-2xl transition-all">ABORT</button>
                        <button type="submit" class="flex-1 py-5 bg-signal-blue text-obsidian font-black text-[9px] uppercase tracking-[0.2em] rounded-2xl transition-all shadow-glow-blue">COMMIT_POLICY</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
