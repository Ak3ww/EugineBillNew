@extends('layouts.enterprise.admin')

@section('title', __('messages.wa_title'))
@section('page-title', __('messages.wa_subtitle'))

@section('admin-content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Premium Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">{{ __('messages.wa_title') }}</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">{{ __('messages.nav_integrations') }}<br><span class="text-brand-indigo">{{ __('messages.wa_title') }}</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                {{ __('messages.wa_subtitle') }}
            </p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.whatsapp.index') }}" class="px-8 py-4 bg-white border border-slate-200 text-slate-400 rounded-2xl text-[9px] font-outfit font-black uppercase tracking-widest hover:text-brand-indigo hover:border-brand-indigo/30 transition-all flex items-center gap-2 italic shadow-sm/soft">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> {{ __('messages.back') }}
            </a>
        </div>
    </div>

    <!-- Metrics Pulse -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <x-enterprise.premium-card class="py-6 group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="send" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Total Sent</p>
                    <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">{{ number_format($stats['total']) }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="py-6 border-success-emerald/20 shadow-sm/soft group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-success-emerald/5 border border-success-emerald/10 rounded-xl flex items-center justify-center text-success-emerald group-hover:scale-110 transition-transform">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Delivery OK</p>
                    <p class="text-3xl font-geist font-black text-success-emerald italic tracking-tighter tabular-nums leading-none">{{ number_format($stats['sent']) }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="py-6 border-danger-rose/20 shadow-sm/soft group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-danger-rose/5 border border-danger-rose/10 rounded-xl flex items-center justify-center text-danger-rose group-hover:scale-110 transition-transform">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Failed Delivery</p>
                    <p class="text-3xl font-geist font-black text-danger-rose italic tracking-tighter tabular-nums leading-none">{{ number_format($stats['failed']) }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>

        <x-enterprise.premium-card class="py-6 border-brand-indigo/20 shadow-sm/soft group">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-10 h-10 bg-brand-indigo/5 border border-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo group-hover:scale-110 transition-transform">
                    <i data-lucide="activity" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[9px] font-outfit font-bold text-slate-400 uppercase tracking-widest mb-1 italic leading-none">Today's Messages</p>
                    <p class="text-3xl font-geist font-black text-saas-text-heading italic tracking-tighter tabular-nums leading-none">{{ number_format($stats['today']) }}</p>
                </div>
            </div>
        </x-enterprise.premium-card>
    </div>

    <!-- Filter Control -->
    <div class="bg-white border border-slate-200/60 p-10 rounded-[3.5rem] shadow-layered-indigo/5">
        <form action="{{ route('admin.whatsapp.logs') }}" method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-6 items-end">
            <div class="md:col-span-1">
                <x-enterprise.form-group label="{{ __('messages.search') }}" icon="search">
                    <x-enterprise.input name="search" value="{{ request('search') }}" placeholder="ID / Phone" class="italic" />
                </x-enterprise.form-group>
            </div>
            <div>
                <x-enterprise.form-group label="{{ __('messages.wa_status') }}" icon="filter">
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value="">{{ __('messages.all_status') }}</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>SENT</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>FAILED</option>
                    </select>
                </x-enterprise.form-group>
            </div>
            <div>
                <x-enterprise.form-group label="Category" icon="layers">
                    <select name="type" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-outfit font-black text-[10px] uppercase tracking-widest italic">
                        <option value="">All Categories</option>
                        @foreach(['invoice', 'reminder', 'suspension', 'voucher', 'custom'] as $t)
                        <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ strtoupper($t) }}</option>
                        @endforeach
                    </select>
                </x-enterprise.form-group>
            </div>
            <div>
                <x-enterprise.form-group label="Start Date" icon="calendar">
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-geist font-bold text-[11px] italic">
                </x-enterprise.form-group>
            </div>
            <div>
                <x-enterprise.form-group label="End Date" icon="calendar">
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-3.5 px-5 outline-none focus:border-brand-indigo/50 transition-all font-geist font-bold text-[11px] italic">
                </x-enterprise.form-group>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-3.5 bg-brand-indigo text-white font-outfit font-black text-[9px] uppercase tracking-widest rounded-xl shadow-layered-indigo hover:scale-105 transition-all italic">{{ __('messages.filter') }}</button>
                <a href="{{ route('admin.whatsapp.logs') }}" class="p-3.5 bg-slate-100 border border-slate-200 text-slate-400 rounded-xl hover:bg-slate-200 transition-all">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Message Logs -->
    <x-enterprise.data-table>
        <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-top-0 z-10 backdrop-blur-md">
            <tr>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Date</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">{{ __('messages.wa_recipient') }}</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">Category</th>
                <th class="px-10 py-5 text-left text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">{{ __('messages.wa_status') }}</th>
                <th class="px-10 py-5 text-right text-[10px] font-outfit font-extrabold text-saas-text-muted uppercase tracking-[0.2em] italic">{{ __('messages.actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            @forelse($logs as $log)
            <tr class="group hover:bg-slate-50/50 transition-all duration-300">
                <td class="px-10 py-6">
                    <div class="flex flex-col">
                        <span class="text-[12px] font-geist font-black text-saas-text-heading italic tabular-nums uppercase">{{ $log->created_at->format('d/m/Y') }}</span>
                        <span class="text-[9px] font-geist font-bold text-slate-300 italic tabular-nums uppercase mt-0.5">{{ $log->created_at->format('H:i:s') }}</span>
                    </div>
                </td>
                <td class="px-10 py-6">
                    <div class="flex flex-col">
                        <span class="text-[13px] font-outfit font-extrabold text-saas-text-heading uppercase italic tracking-tight group-hover:text-brand-indigo transition-colors">{{ $log->customer->name ?? 'Unknown' }}</span>
                        <span class="text-[9px] font-geist font-black text-success-emerald uppercase flex items-center gap-1.5 opacity-60 mt-0.5">
                            <i data-lucide="message-square" class="w-3 h-3"></i> {{ $log->phone }}
                        </span>
                    </div>
                </td>
                <td class="px-10 py-6">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-slate-50 border border-slate-100 text-slate-400 rounded-lg text-[8px] font-outfit font-black uppercase tracking-widest italic">{{ $log->type }}</span>
                        @if($log->invoice)
                        <a href="{{ route('admin.invoices.show', $log->invoice) }}" class="px-3 py-1 bg-brand-indigo/5 text-brand-indigo border border-brand-indigo/10 rounded-lg text-[8px] font-outfit font-black uppercase tracking-widest hover:bg-brand-indigo/10 transition-all italic">INV_{{ $log->invoice->invoice_number }}</a>
                        @endif
                    </div>
                </td>
                <td class="px-10 py-6">
                    @if($log->status == 'sent')
                    <x-enterprise.badge variant="success" size="sm" class="italic flex items-center gap-2">
                        <span class="w-1 h-1 bg-current rounded-full animate-pulse shadow-[0_0_8px_currentColor]"></span> SENT
                    </x-enterprise.badge>
                    @elseif($log->status == 'failed')
                    <div class="flex flex-col gap-1.5">
                        <x-enterprise.badge variant="danger" size="sm" class="italic w-fit">FAILED</x-enterprise.badge>
                        <span class="text-[8px] font-outfit font-bold text-danger-rose uppercase tracking-tight italic pl-1">{{ Str::limit($log->error_message, 24) }}</span>
                    </div>
                    @else
                    <x-enterprise.badge variant="warning" size="sm" class="italic">Queued</x-enterprise.badge>
                    @endif
                </td>
                <td class="px-10 py-6">
                    <div class="flex items-center justify-end gap-3">
                        <button onclick="showMessage({{ $log->id }})" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-brand-indigo hover:border-brand-indigo/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="View Message">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                        @if($log->status == 'failed')
                        <button onclick="resendMessage({{ $log->id }})" class="w-10 h-10 bg-white border border-slate-200 text-slate-400 hover:text-success-emerald hover:border-success-emerald/30 rounded-xl flex items-center justify-center transition-all shadow-sm" title="Resend">
                            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                        </button>
                        @endif
                    </div>
                    <div id="message-{{ $log->id }}" class="hidden">{{ $log->message }}</div>
                    @if($log->error_message)
                    <div id="error-{{ $log->id }}" class="hidden">{{ $log->error_message }}</div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-10 py-32 text-center grayscale opacity-60">
                    <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6 shadow-inner/soft">
                        <i data-lucide="inbox" class="w-10 h-10 text-slate-200"></i>
                    </div>
                    <h5 class="text-[13px] font-outfit font-black text-saas-text-heading uppercase tracking-widest italic">No Logs Found</h5>
                    <p class="text-[10px] font-outfit font-bold text-saas-text-muted mt-2 italic">No communication history found in this range.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </x-enterprise.data-table>

    @if($logs->hasPages())
    <div class="mt-12">
        {{ $logs->links() }}
    </div>
    @endif
</div>

<script>
function showMessage(id) {
    const message = document.getElementById('message-' + id).innerText;
    const errorEl = document.getElementById('error-' + id);
    const error = errorEl ? errorEl.innerText : null;
    
    let html = `
        <div class="space-y-6 text-left">
            <div class="p-10 bg-white border border-slate-200/60 rounded-[3rem] shadow-2xl relative overflow-hidden">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-brand-indigo/5 border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm/soft">
                        <i data-lucide="message-square" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-outfit font-black text-slate-400 uppercase tracking-widest block italic leading-none mb-1">Message Detail</span>
                        <span class="text-[14px] font-outfit font-black text-saas-text-heading uppercase italic tracking-tight">Message Content</span>
                    </div>
                </div>
                <div class="p-8 bg-slate-50/80 border border-slate-100 rounded-[2rem] text-[12px] font-geist font-bold text-saas-text-heading leading-relaxed italic whitespace-pre-wrap selection:bg-brand-indigo/10">${message}</div>
                <i data-lucide="terminal" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.03] pointer-events-none"></i>
            </div>
    `;
    
    if (error) {
        html += `
            <div class="p-10 bg-danger-rose/5 border border-danger-rose/10 rounded-[3rem] relative overflow-hidden group">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 bg-white border border-danger-rose/20 rounded-xl flex items-center justify-center text-danger-rose shadow-sm group-hover:scale-110 transition-transform">
                        <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                    </div>
                    <span class="text-[10px] font-outfit font-black text-danger-rose uppercase tracking-widest italic opacity-80">Error Message</span>
                </div>
                <p class="text-[11px] font-geist font-black text-saas-text-heading uppercase italic pl-14">${error}</p>
                <i data-lucide="shield-alert" class="absolute -right-8 -bottom-8 w-32 h-32 text-danger-rose opacity-[0.03] pointer-events-none"></i>
            </div>
        `;
    }
    
    html += '</div>';
    
    Swal.fire({
        title: null,
        html: html,
        width: 650,
        background: 'transparent',
        showConfirmButton: false,
        showCloseButton: true,
        customClass: {
            popup: 'rounded-[3.5rem]',
            closeButton: 'bg-white border border-slate-200 text-slate-400 hover:text-saas-text-heading rounded-full w-12 h-12 shadow-sm'
        },
        didOpen: () => {
            lucide.createIcons();
        }
    });
}

function resendMessage(id) {
    _showConfirm({
        title: 'Resend Message?',
        message: 'Are you sure you want to resend this message to the recipient?',
        variant: 'brand',
        onConfirm: () => {
             fetch('{{ url("admin/whatsapp/resend") }}/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    _showSuccessToast('Message Sent');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    _showErrorToast('Failed to resend: ' + data.message);
                }
            });
        }
    });
}
</script>
@endsection
