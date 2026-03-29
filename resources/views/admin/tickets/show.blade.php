@extends('layouts.enterprise.admin')

@section('page-title', 'Support Interaction Hub')
@section('title', 'Ticket Intelligence: ' . $ticket->ticket_number)

@section('topbar-stats')
    <div class="flex items-center gap-4">
        <x-enterprise.back-button route="admin.tickets.index" />
        <div class="h-4 w-px bg-slate-200"></div>
        <div class="flex flex-col">
            <h1 class="text-[12px] font-headings font-black text-saas-text-heading uppercase tracking-tight leading-none">#{{ $ticket->ticket_number }}</h1>
            <p class="text-[8px] font-headings font-bold text-slate-400 uppercase tracking-widest mt-1">{{ Str::limit($ticket->subject, 30) }}</p>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Interaction Timeline (Left) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Original Pulse -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rotate-45 translate-x-16 -translate-y-16 opacity-50"></div>
                <div class="flex items-start gap-6 relative">
                    <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 shrink-0 shadow-inner">
                        <i data-lucide="user" class="w-6 h-6"></i>
                    </div>
                    <div class="flex-1 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="text-[13px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-tight italic">{{ $ticket->customer->name }} <span class="text-slate-300 font-bold ml-1"> (Subscriber)</span></h4>
                            <span class="text-[10px] font-geist font-bold text-slate-300 uppercase italic tabular-nums">{{ $ticket->created_at->format('d M Y | H:i') }}</span>
                        </div>
                        <div class="bg-slate-50/50 p-6 rounded-[2rem] border border-slate-100 text-[13px] font-outfit font-bold text-saas-text-muted leading-relaxed italic">
                            {{ $ticket->description }}
                        </div>
                    </div>
                </div>
            </x-enterprise.premium-card>

            <!-- Reply Stream -->
            @foreach($ticket->replies as $reply)
            <div class="animate-in fade-in slide-in-from-left-4 duration-500">
                @if($reply->is_internal)
                <!-- Internal Intelligence Note -->
                <div class="relative pl-12">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-warning-amber/30 rounded-full"></div>
                    <x-enterprise.premium-card class="bg-warning-amber/[0.02] border-warning-amber/20 shadow-sm p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-warning-amber border border-warning-amber shadow-layered-orange flex items-center justify-center text-white shrink-0">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                            <div class="flex-1 space-y-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="text-[11px] font-outfit font-black text-warning-amber uppercase tracking-widest italic">INTERNAL INTELLIGENCE</span>
                                        <span class="text-[10px] font-outfit font-bold text-slate-400 leading-none">by {{ $reply->author_name }}</span>
                                    </div>
                                    <span class="text-[9px] font-geist font-bold text-slate-300 uppercase italic tabular-nums">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="text-[12px] font-outfit font-bold text-saas-text-muted italic leading-relaxed">
                                    {{ $reply->message }}
                                </div>
                            </div>
                        </div>
                    </x-enterprise.premium-card>
                </div>
                @else
                <!-- Standard Support Interaction -->
                <div class="flex items-start gap-6 {{ $reply->user ? 'flex-row-reverse' : '' }}">
                    <div class="w-10 h-10 rounded-xl {{ $reply->user ? 'bg-brand-indigo shadow-layered-indigo text-white' : 'bg-slate-50 border border-slate-200 text-slate-400' }} flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $reply->user ? 'headset' : 'user' }}" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1 space-y-2 {{ $reply->user ? 'text-right' : '' }}">
                         <div class="flex items-center gap-3 {{ $reply->user ? 'justify-end' : '' }}">
                            <span class="text-[11px] font-outfit font-black text-saas-text-heading uppercase tracking-tight italic">{{ $reply->author_name }}</span>
                            <span class="text-[9px] font-geist font-bold text-slate-300 uppercase italic tabular-nums">{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="inline-block px-8 py-5 {{ $reply->user ? 'bg-brand-indigo text-white rounded-t-[2rem] rounded-bl-[2rem]' : 'bg-white border border-slate-200/60 shadow-sm rounded-t-[2rem] rounded-br-[2rem] text-saas-text-muted' }} text-[13px] font-outfit font-bold leading-relaxed italic text-left max-w-[90%]">
                            {{ $reply->message }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endforeach

            <!-- Interaction Composer -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered p-2">
                <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST" id="replyForm" class="space-y-6 p-4">
                    @csrf
                    <div class="relative group">
                        <textarea name="message" rows="5" required
                            class="w-full px-8 py-6 bg-slate-50 border border-slate-200 rounded-[2.5rem] text-[13px] font-outfit font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-inner"
                            placeholder="Compose intelligence response or internal note..."></textarea>
                    </div>
                    
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                        <label class="relative inline-flex items-center cursor-pointer group">
                            <input type="checkbox" name="is_internal" value="1" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-warning-amber"></div>
                            <span class="ml-3 text-[10px] font-outfit font-black text-saas-text-muted uppercase tracking-widest italic group-hover:text-warning-amber transition-colors">Internal Intelligence Note</span>
                        </label>
                        
                        <div class="flex items-center gap-4 w-full md:w-auto">
                            <div class="relative flex-1 md:w-48">
                                <select name="status" class="w-full appearance-none pl-5 pr-10 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[10px] font-outfit font-black text-saas-text-heading uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer italic">
                                    <option value="">KEEP CURRENT STATUS</option>
                                    <option value="in_progress">TRANSITION: IN_PROGRESS</option>
                                    <option value="waiting_customer">TRANSITION: WAITING_CUST</option>
                                    <option value="resolved">TRANSITION: RESOLVED</option>
                                    <option value="closed">TRANSITION: CLOSED</option>
                                </select>
                                <i data-lucide="chevron-up" class="absolute right-4 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-300 pointer-events-none"></i>
                            </div>
                            
                            <button type="submit" class="px-10 py-3.5 bg-brand-indigo text-white rounded-xl text-[10px] font-outfit font-black uppercase tracking-widest shadow-layered-indigo hover:scale-105 active:scale-95 transition-all italic flex items-center gap-2" onclick="submitReply(this)">
                                 DISPATCH REPLY <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </x-enterprise.premium-card>
        </div>

        <!-- Support Governance (Right) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Lifecycle Controls -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered">
                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                    <i data-lucide="gantt-chart" class="w-4 h-4 text-brand-indigo"></i> Lifecycle Controls
                </h3>
                
                <div class="space-y-8">
                    <x-enterprise.form-group label="Operational Status" name="status">
                        <form action="{{ route('admin.tickets.status', $ticket) }}" method="POST" id="statusForm">
                            @csrf
                            <div class="relative">
                                <select name="status" onchange="this.form.submit()" class="w-full appearance-none pl-6 pr-12 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-[12px] font-geist font-black text-saas-text-heading uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer italic">
                                    <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>OPEN_PENDING</option>
                                    <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>ACTIVE_CALIBRATING</option>
                                    <option value="waiting_customer" {{ $ticket->status == 'waiting_customer' ? 'selected' : '' }}>WAITING_RESPONSE</option>
                                    <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>THREAT_RESOLVED</option>
                                    <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>ARCHIVED_CLOSED</option>
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                            </div>
                        </form>
                    </x-enterprise.form-group>

                    <div class="flex items-center justify-between p-5 bg-slate-50 border border-slate-100 rounded-2xl shadow-sm/soft">
                        <span class="text-[10px] font-outfit font-extrabold text-slate-400 uppercase tracking-widest italic leading-none">Priority Rank</span>
                        <x-enterprise.badge 
                            :variant="$ticket->priority == 'urgent' ? 'danger' : ($ticket->priority == 'high' ? 'warning' : 'neutral')"
                            size="sm"
                            class="italic font-extrabold px-6">
                            {{ strtoupper($ticket->priority) }}
                        </x-enterprise.badge>
                    </div>

                    <x-enterprise.form-group label="Assigned Technician" name="assigned_to">
                        <form action="{{ route('admin.tickets.assign', $ticket) }}" method="POST" id="assignForm">
                            @csrf
                            <div class="relative">
                                <select name="assigned_to" onchange="this.form.submit()" class="w-full appearance-none pl-6 pr-12 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-[12px] font-geist font-bold text-saas-text-muted uppercase tracking-tight focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all cursor-pointer italic">
                                    <option value="">-- UNASSIGNED_NULL --</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>
                                        {{ strtoupper($user->name) }}
                                    </option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                            </div>
                        </form>
                    </x-enterprise.form-group>
                </div>

                <div class="mt-10 pt-8 border-t border-slate-100 space-y-4">
                    <div class="flex justify-between items-center text-[10px] font-outfit font-bold text-slate-400 uppercase italic px-1">
                        <span>Category</span>
                        <span class="text-saas-text-heading font-black">{{ $ticket->category_label }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[10px] font-outfit font-bold text-slate-400 uppercase italic px-1">
                        <span>Provisioned</span>
                        <span class="text-saas-text-muted tabular-nums">{{ $ticket->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if($ticket->resolved_at)
                    <div class="flex justify-between items-center text-[10px] font-outfit font-bold text-success-emerald uppercase italic px-1">
                        <span>Resolved</span>
                        <span class="tabular-nums">{{ $ticket->resolved_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @endif
                </div>
            </x-enterprise.premium-card>

            <!-- Subscriber Profile QuickView -->
            <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered relative overflow-hidden p-0">
                <div class="p-8">
                     <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic mb-8 flex items-center gap-2">
                        <i data-lucide="user" class="w-4 h-4 text-brand-indigo"></i> Subscriber Entity
                    </h3>
                    
                    <div class="flex items-center gap-6 mb-8 group">
                        <div class="w-16 h-16 bg-slate-50 border-2 border-slate-100 rounded-[1.5rem] flex items-center justify-center text-brand-indigo text-xl font-black italic shadow-inner group-hover:bg-brand-indigo group-hover:text-white transition-all duration-500">
                            {{ substr($ticket->customer->name, 0, 1) }}
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-[15px] font-outfit font-black text-saas-text-heading italic leading-none truncate w-40">{{ $ticket->customer->name }}</h4>
                            <p class="text-[11px] font-geist font-bold text-slate-400 tabular-nums italic">{{ $ticket->customer->phone }}</p>
                        </div>
                    </div>

                    <a href="{{ route('admin.customers.show', $ticket->customer) }}" class="flex items-center justify-center gap-2 w-full py-4 bg-slate-50 border border-slate-100 text-saas-text-muted rounded-2xl text-[9px] font-outfit font-black uppercase tracking-widest italic hover:bg-brand-indigo hover:text-white hover:border-brand-indigo transition-all">
                        DRILL DOWN PROFILE <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                
                <!-- Quick Contact -->
                <div class="grid grid-cols-2 border-t border-slate-100">
                    <a href="tel:{{ $ticket->customer->phone }}" class="p-4 flex flex-col items-center gap-1 border-r border-slate-100 hover:bg-success-emerald/[0.03] transition-colors group">
                        <i data-lucide="phone" class="w-4 h-4 text-slate-300 group-hover:text-success-emerald transition-colors"></i>
                        <span class="text-[8px] font-outfit font-black text-slate-400 uppercase italic">Voice Call</span>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $ticket->customer->phone) }}" target="_blank" class="p-4 flex flex-col items-center gap-1 hover:bg-brand-indigo/[0.03] transition-colors group">
                        <i data-lucide="message-square" class="w-4 h-4 text-slate-300 group-hover:text-brand-indigo transition-colors"></i>
                        <span class="text-[8px] font-outfit font-black text-slate-400 uppercase italic">WhatsApp</span>
                    </a>
                </div>
            </x-enterprise.premium-card>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function submitReply(btn) {
        const form = document.getElementById('replyForm');
        if(form.checkValidity()) {
            btn.disabled = true;
            btn.innerHTML = '<div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-2"></div> DISPATCHING...';
            btn.classList.add('opacity-80', 'cursor-wait');
            form.submit();
        }
    }
</script>
@endpush
@endsection
