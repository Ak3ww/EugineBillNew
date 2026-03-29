@extends('layouts.enterprise.admin')

@section('title', 'Ticket Provisioning: New Node')
@section('page-title', 'Support Lifecycle Expansion')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 px-2">
        <div class="space-y-4">
            <div class="inline-flex items-center px-4 py-1.5 bg-brand-indigo/5 border border-brand-indigo/10 rounded-full">
                <span class="text-[10px] font-outfit font-extrabold text-brand-indigo uppercase tracking-[0.2em]">Support Protocol Alpha</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic uppercase leading-none">Ticket<br><span class="text-brand-indigo">Provisioning</span></h1>
            <p class="text-[11px] font-outfit font-bold text-saas-text-muted uppercase tracking-[0.3em] mt-3 italic leading-none">
                Registering a new manual support request into the interaction matrix
            </p>
        </div>
        <div class="flex items-center gap-3">
            <x-enterprise.button :route="route('admin.tickets.index')" variant="secondary" size="lg" class="shadow-sm">
                <i data-lucide="chevron-left" class="w-4 h-4 mr-2" style="stroke-width: 2"></i> BACK TO MATRIX
            </x-enterprise.button>
        </div>
    </div>

    <!-- Provisioning Architecture -->
    <form action="{{ route('admin.tickets.store') }}" method="POST" id="ticketForm">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-12 space-y-8">
                <x-enterprise.premium-card class="bg-white border-slate-200/60 shadow-layered overflow-hidden relative">
                    <!-- Highlight Gradient -->
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-indigo via-brand-indigo/30 to-transparent"></div>
                    
                    <div class="space-y-10 p-2">
                        <!-- Entity Context -->
                        <div class="space-y-8">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-brand-indigo/5 flex items-center justify-center border border-brand-indigo/10 text-brand-indigo">
                                    <i data-lucide="user" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Subscriber Context</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <x-enterprise.form-group label="Subscriber Entity" name="customer_id">
                                    <div class="relative">
                                        <select name="customer_id" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-heading focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft italic">
                                            <option value="">SELECT SUBSCRIBER...</option>
                                            @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ strtoupper($customer->name) }} <span class="mx-1 opacity-20">|</span> {{ $customer->phone }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                    @error('customer_id')<p class="mt-2 text-[9px] font-bold text-danger-rose uppercase tracking-widest italic">{{ $message }}</p>@enderror
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Interactive Subject" name="subject">
                                    <x-enterprise.input name="subject" required placeholder="Describe the core issue..." :value="old('subject')" class="font-bold uppercase italic tracking-tight" />
                                </x-enterprise.form-group>
                            </div>
                        </div>

                        <!-- Technical Logistics -->
                        <div class="space-y-8 pt-8 border-t border-slate-100">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-warning-amber/5 flex items-center justify-center border border-warning-amber/10 text-warning-amber">
                                    <i data-lucide="settings-2" class="w-5 h-5" style="stroke-width: 1.5"></i>
                                </div>
                                <h3 class="text-[11px] font-outfit font-extrabold text-saas-text-heading uppercase tracking-[0.2em] italic">Intelligence Metrics</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                <x-enterprise.form-group label="Support Category" name="category">
                                    <div class="relative">
                                        <select name="category" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-black text-saas-text-heading uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft italic">
                                            <option value="technical" {{ old('category') == 'technical' ? 'selected' : '' }}>TECHNICAL_ISSUE</option>
                                            <option value="billing" {{ old('category') == 'billing' ? 'selected' : '' }}>BILLING_INQUIRY</option>
                                            <option value="installation" {{ old('category') == 'installation' ? 'selected' : '' }}>NEW_INSTALLATION</option>
                                            <option value="complaint" {{ old('category') == 'complaint' ? 'selected' : '' }}>SERVICE_COMPLAINT</option>
                                            <option value="inquiry" {{ old('category') == 'inquiry' ? 'selected' : '' }}>GENERAL_INQUIRY</option>
                                            <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>OTHER_NULL</option>
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Priority Rank" name="priority">
                                    <div class="relative">
                                        <select name="priority" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-black text-saas-text-heading uppercase tracking-widest focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft italic">
                                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>LOW_NORMAL</option>
                                            <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>MEDIUM_PRIORITY</option>
                                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>HIGH_URGENCY</option>
                                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>CRITICAL_URGENT</option>
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                </x-enterprise.form-group>

                                <x-enterprise.form-group label="Assign Technician" name="assigned_to">
                                    <div class="relative">
                                        <select name="assigned_to" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-[13px] font-geist font-bold text-saas-text-muted uppercase italic tracking-tight focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none appearance-none transition-all shadow-sm/soft">
                                            <option value="">-- UNASSIGNED_PENDING --</option>
                                            @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                                {{ strtoupper($user->name) }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <i data-lucide="chevron-down" class="absolute right-6 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none"></i>
                                    </div>
                                </x-enterprise.form-group>
                            </div>
                        </div>

                        <!-- Logistics Description -->
                        <div class="pt-8 border-t border-slate-100">
                             <x-enterprise.form-group label="Detailed Intelligence Log (Description)" name="description">
                                <textarea name="description" rows="8" required
                                    class="w-full px-8 py-6 bg-slate-50 border border-slate-200 rounded-[2.5rem] text-[13px] font-outfit font-bold text-saas-text-heading placeholder:text-slate-400 focus:ring-4 focus:ring-brand-indigo/10 focus:border-brand-indigo outline-none transition-all shadow-inner italic"
                                    placeholder="Describe the issue or request in detail for the technical team...">{{ old('description') }}</textarea>
                                @error('description')<p class="mt-2 text-[9px] font-bold text-danger-rose uppercase tracking-widest italic">{{ $message }}</p>@enderror
                             </x-enterprise.form-group>
                        </div>
                    </div>
                </x-enterprise.premium-card>

                <!-- Action Control Hub -->
                <div class="flex flex-col items-center gap-6 pt-6">
                    <button type="submit" class="w-full md:w-auto px-24 py-6 bg-brand-indigo text-white rounded-[2rem] text-[11px] font-black uppercase tracking-[0.4em] shadow-layered-indigo hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 italic" onclick="submitTicket(this)">
                        REGISTER TICKET NODE <i data-lucide="shield-plus" class="w-5 h-5"></i>
                    </button>
                    
                    <div class="bg-brand-indigo/[0.03] px-8 py-4 rounded-3xl border border-brand-indigo/10">
                        <p class="text-[9px] font-outfit font-bold text-brand-indigo uppercase tracking-widest leading-relaxed italic text-center max-w-lg">
                            Registration Protocol: Once provisioned, the customer will receive an automated notification via the subscriber portal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Scripts -->
<script>
    function submitTicket(btn) {
        const form = document.getElementById('ticketForm');
        if(form.checkValidity()) {
            btn.disabled = true;
            btn.innerHTML = '<div class="w-5 h-5 border-3 border-white/30 border-t-white rounded-full animate-spin mr-3"></div> INITIALIZING PROTOCOL...';
            btn.classList.add('opacity-80', 'cursor-wait');
            form.submit();
        }
    }
</script>
@endsection
