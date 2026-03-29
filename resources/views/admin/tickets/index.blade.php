@extends('layouts.enterprise.admin')

@section('title', 'Support Tickets')
@section('page-title', 'Ticket Management')

@push('styles')
<style>
    .kanban-col { min-height: 500px; transition: background-color 0.3s; }
    .sortable-ghost { opacity: 0.3; transform: scale(0.95); border: 2px dashed #6366f1 !important; }
    .ticket-card { cursor: grab; }
    .ticket-card:active { cursor: grabbing; }
    .scrollbar-hide::-webkit-scrollbar { width: 0px; background: transparent; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush

@section('content')
<div class="space-y-10 animate-in fade-in slide-in-from-bottom-5 duration-1000 pb-24 h-[calc(100vh-140px)] flex flex-col">

    <!-- Kanban Board Ecosystem -->
    <div class="flex-1 overflow-x-auto overflow-y-hidden scrollbar-hide -mx-2 px-2">
        <div class="flex h-full space-x-8 pb-6" style="min-width: 1400px;">
            
            @php
                $columns = [
                    'open' => [
                        'title' => 'Inbox / Open', 
                        'subtitle' => 'Unassigned or new requests',
                        'icon' => 'inbox', 
                        'color' => 'brand-indigo', 
                        'bg' => 'bg-brand-indigo/[0.02]',
                        'border' => 'border-brand-indigo/20'
                    ],
                        'title' => 'In Progress', 
                        'subtitle' => 'Currently being handled',
                        'icon' => 'settings', 
                        'color' => 'warning-amber', 
                        'bg' => 'bg-warning-amber/[0.02]',
                        'border' => 'border-warning-amber/20'
                    ],
                    'waiting_customer' => [
                        'title' => 'Pending Response', 
                        'subtitle' => 'Waiting for subscriber',
                        'icon' => 'user-check', 
                        'color' => 'indigo-400', 
                        'bg' => 'bg-slate-50',
                        'border' => 'border-slate-200'
                    ],
                    'resolved' => [
                        'title' => 'Resolved', 
                        'subtitle' => 'Completed tickets',
                        'icon' => 'shield-check', 
                        'color' => 'success-emerald', 
                        'bg' => 'bg-success-emerald/[0.02]',
                        'border' => 'border-success-emerald/20'
                    ],
                ];
            @endphp

            @foreach($columns as $status => $col)
            <!-- Intelligence Column -->
            <div class="flex flex-col w-80 lg:w-96 flex-shrink-0 group/col">
                <div class="flex items-center justify-between mb-5 px-2">
                    <div class="space-y-0.5">
                        <h3 class="font-outfit font-extrabold text-saas-text-heading flex items-center gap-2 text-[13px] uppercase tracking-wider italic">
                            <i data-lucide="{{ $col['icon'] }}" class="w-4 h-4 text-{{ $col['color'] }}" style="stroke-width: 2.5"></i> 
                            {{ $col['title'] }}
                        </h3>
                        <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest italic opacity-60 leading-none">{{ $col['subtitle'] }}</p>
                    </div>
                    <span class="bg-white border border-slate-200 shadow-sm text-saas-text-muted py-1 px-3 rounded-xl text-[10px] font-geist font-black tabular-nums group-hover/col:border-brand-indigo/30 group-hover/col:text-brand-indigo transition-all">
                        {{ $tickets->where('status', $status)->count() }}
                    </span>
                </div>
                
                <div class="flex-1 {{ $col['bg'] }} border-t-2 {{ $col['border'] }} rounded-[2.5rem] p-4 overflow-y-auto scrollbar-hide kanban-col shadow-inner/soft" data-status="{{ $status }}">
                    @foreach($tickets->where('status', $status) as $ticket)
                        <!-- Support Ticket Intelligence Card -->
                        <div class="ticket-card bg-white p-6 rounded-3xl border border-slate-200/60 mb-5 hover:shadow-layered group/card transition-all duration-300 relative isolate overflow-hidden" data-id="{{ $ticket->id }}">
                            <!-- Priority Indicator Ribbon -->
                            @php
                                $pColor = $ticket->priority == 'urgent' ? 'bg-danger-rose' : ($ticket->priority == 'high' ? 'bg-warning-amber' : ($ticket->priority == 'medium' ? 'bg-brand-indigo' : 'bg-slate-400'));
                            @endphp
                            <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-bl from-slate-50 to-transparent -z-10 opacity-50"></div>
                            <div class="absolute top-6 right-6 w-1.5 h-1.5 rounded-full {{ $pColor }} animate-pulse shadow-[0_0_8px_currentColor]"></div>

                            <div class="flex flex-col h-full space-y-4">
                                <!-- ID & Priority -->
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-geist font-black text-slate-300 tracking-widest uppercase group-hover/card:text-brand-indigo transition-colors italic">#{{ $ticket->ticket_number }}</span>
                                    <x-enterprise.badge 
                                        :variant="$ticket->priority == 'urgent' ? 'danger' : ($ticket->priority == 'high' ? 'warning' : ($ticket->priority == 'medium' ? 'neutral' : 'neutral'))"
                                        size="xs"
                                        class="italic font-extrabold uppercase py-0 leading-none scale-90 origin-right">
                                        {{ $ticket->priority }}
                                    </x-enterprise.badge>
                                </div>

                                <!-- Subject Core -->
                                <div class="space-y-1">
                                    <h4 class="font-outfit font-extrabold text-saas-text-heading text-[14px] leading-snug tracking-tight italic group-hover/card:text-brand-indigo transition-colors">{{ Str::limit($ticket->subject, 60) }}</h4>
                                    <p class="text-[11px] font-outfit font-bold text-saas-text-muted line-clamp-2 leading-relaxed opacity-80">{{ Str::limit(strip_tags($ticket->description), 90) }}</p>
                                </div>
                                
                                <!-- Identity Footer -->
                                <div class="flex items-center justify-between pt-4 border-t border-slate-50 mt-auto">
                                    <a href="{{ route('admin.customers.show', $ticket->customer) }}" class="flex items-center gap-2.5 group/link max-w-[150px]">
                                        <div class="h-7 w-7 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 text-[10px] font-black italic shadow-inner/soft group-hover/link:bg-brand-indigo group-hover/link:text-white transition-all">
                                            {{ substr($ticket->customer->name ?? '?', 0, 1) }}
                                        </div>
                                        <span class="text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-tight truncate group-hover/link:text-saas-text-heading transition-all italic">{{ $ticket->customer->name ?? 'SYSTEM_NODE' }}</span>
                                    </a>
                                    
                                    <div class="flex items-center gap-2">
                                        <span class="text-[9px] font-geist font-bold text-slate-300 uppercase italic tabular-nums">{{ $ticket->created_at->diffForHumans(null, true) }}</span>
                                        <a href="{{ route('admin.tickets.show', $ticket) }}" class="w-8 h-8 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-center text-slate-300 hover:text-brand-indigo hover:border-brand-indigo/30 hover:shadow-sm transition-all" title="View Details">
                                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5" style="stroke-width: 3"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($tickets->where('status', $status)->isEmpty())
                        <div class="h-64 flex flex-col items-center justify-center text-center opacity-20 grayscale scale-90">
                            <i data-lucide="{{ $col['icon'] }}" class="w-12 h-12 mb-4 text-slate-400"></i>
                            <p class="text-[10px] font-outfit font-black uppercase tracking-[0.2em] italic">No active cards</p>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const columns = document.querySelectorAll('.kanban-col');
        
        columns.forEach(col => {
            new Sortable(col, {
                group: 'tickets', 
                animation: 250,
                ghostClass: 'sortable-ghost',
                dragClass: 'opacity-50',
                onEnd: function (evt) {
                    const itemEl = evt.item;
                    const toStage = evt.to.dataset.status;
                    const ticketId = itemEl.dataset.id;
                    
                    if(evt.from === evt.to) return;

                    // Execute Protocol Level Status Shift
                    fetch(`/admin/tickets/${ticketId}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ status: toStage })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(!data.success) {
                            alert('Protocol shift failed. Reverting sequence.');
                            location.reload();
                        } else {
                            updateCounters();
                        }
                    })
                    .catch(error => {
                        console.error('Sequence Error:', error);
                        location.reload();
                    });
                },
            });
        });

        function updateCounters() {
            columns.forEach(col => {
                const count = col.querySelectorAll('.ticket-card').length;
                const badge = col.closest('.group\\/col').querySelector('.tabular-nums');
                if(badge) badge.innerText = count;
            });
        }
    });
</script>
@endpush
