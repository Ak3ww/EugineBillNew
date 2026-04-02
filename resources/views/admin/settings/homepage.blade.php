@extends('layouts.enterprise.admin')

@section('title', 'Content Matrix: Landing Page')
@section('page-title-prefix', 'Marketing')
@section('page-title-suffix', 'Landing Page Editor')

@section('topbar-actions')
    <div class="flex items-center gap-3">
        {{-- Status Badge --}}
        @if($settings->is_published)
            <span class="px-4 h-8 bg-success-emerald/10 text-success-emerald font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl flex items-center gap-2">
                <span class="w-2 h-2 bg-success-emerald rounded-full animate-pulse"></span> PUBLISHED
            </span>
        @else
            <span class="px-4 h-8 bg-warning-amber/10 text-warning-amber font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl flex items-center gap-2">
                <span class="w-2 h-2 bg-warning-amber rounded-full"></span> DRAFT
            </span>
        @endif
        
        <a href="{{ route('admin.settings.homepage.preview') }}" target="_blank" class="px-6 h-9 bg-slate-100 text-slate-700 font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl hover:bg-slate-200 active:scale-95 transition-all flex items-center gap-2 border border-slate-200">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i> PREVIEW
        </a>
        <button type="button" onclick="document.getElementById('homepage-form').requestSubmit()" class="px-6 h-9 bg-slate-700 text-white font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl hover:bg-slate-600 active:scale-95 transition-all flex items-center gap-2">
            <i data-lucide="save" class="w-3.5 h-3.5"></i> SIMPAN DRAFT
        </button>
        <button type="button" onclick="publishContent()" class="px-8 h-9 bg-brand-indigo text-white font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl shadow-glow-indigo hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
            <i data-lucide="rocket" class="w-3.5 h-3.5"></i> PUBLISH
        </button>
    </div>
@endsection

@section('content')
<div class="space-y-8 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    {{-- Directive Indicator --}}
    <div class="p-6 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2rem] flex items-center gap-5">
        <div class="w-12 h-12 bg-white border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm">
            <i data-lucide="layout-template" class="w-6 h-6"></i>
        </div>
        <div>
            <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em] block leading-none mb-1">Spatie-Powered CMS</span>
            <p class="text-[12px] font-montserrat font-extrabold text-saas-text-heading uppercase tracking-tight">Kelola Konten Landing Page Eugine Media Group — Draft → Preview → Publish</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.homepage.update') }}" method="POST" id="homepage-form" class="space-y-8">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            {{-- ═══════════════════════════════════════ --}}
            {{-- HERO SECTION --}}
            {{-- ═══════════════════════════════════════ --}}
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group lg:col-span-2">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase flex items-center gap-3">
                        <i data-lucide="zap" class="w-5 h-5 text-brand-indigo"></i> HERO SECTION
                    </h3>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Visible</span>
                        <input type="checkbox" name="visibility_hero" value="1" {{ ($settings->section_visibility['hero'] ?? true) ? 'checked' : '' }}
                            class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                            before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                    </label>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <x-enterprise.form-group label="HERO TITLE (H1)" name="hero_title">
                            <x-enterprise.input name="hero_title" value="{{ $settings->hero_title }}" placeholder="Konektivitas Tanpa Batas" />
                        </x-enterprise.form-group>
                        
                        <x-enterprise.form-group label="SUBTITLE / TAGLINE" name="hero_subtitle">
                            <x-enterprise.input name="hero_subtitle" value="{{ $settings->hero_subtitle }}" placeholder="IT and Network Solution" />
                        </x-enterprise.form-group>
                    </div>
                    <div class="space-y-6">
                        <x-enterprise.form-group label="HERO DESCRIPTION" name="hero_description">
                            <textarea name="hero_description" rows="4" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-3 px-5 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px] uppercase tracking-tight shadow-inner/soft resize-none">{{ $settings->hero_description }}</textarea>
                        </x-enterprise.form-group>
                    </div>
                </div>
                <i data-lucide="monitor" class="absolute -right-12 -bottom-12 w-40 h-40 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>

            {{-- ═══════════════════════════════════════ --}}
            {{-- CTA BUTTONS --}}
            {{-- ═══════════════════════════════════════ --}}
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-8 flex items-center gap-3">
                    <i data-lucide="mouse-pointer-2" class="w-5 h-5 text-success-emerald"></i> CALL TO ACTION
                </h3>
                <div class="space-y-6">
                    <x-enterprise.form-group label="TOMBOL UTAMA" name="cta_primary_label">
                        <x-enterprise.input name="cta_primary_label" value="{{ $settings->cta_primary_label }}" placeholder="Lihat Paket Internet" />
                    </x-enterprise.form-group>
                    
                    <x-enterprise.form-group label="TOMBOL SEKUNDER" name="cta_secondary_label">
                        <x-enterprise.input name="cta_secondary_label" value="{{ $settings->cta_secondary_label }}" placeholder="Lacak Pesanan" />
                    </x-enterprise.form-group>

                    <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl">
                        <div class="flex items-center gap-2 mb-2">
                            <i data-lucide="info" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Routing Info</span>
                        </div>
                        <p class="text-[10px] font-montserrat font-bold text-slate-500 leading-relaxed uppercase opacity-70">
                            Tombol otomatis mengarah ke sistem Paket Internet dan Pelacakan Order yang terintegrasi.
                        </p>
                    </div>
                </div>
                <i data-lucide="navigation" class="absolute -right-10 -bottom-10 w-36 h-36 text-success-emerald opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>

            {{-- ═══════════════════════════════════════ --}}
            {{-- ABOUT SECTION --}}
            {{-- ═══════════════════════════════════════ --}}
            <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase flex items-center gap-3">
                        <i data-lucide="building-2" class="w-5 h-5 text-blue-500"></i> ABOUT SECTION
                    </h3>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Visible</span>
                        <input type="checkbox" name="visibility_about" value="1" {{ ($settings->section_visibility['about'] ?? true) ? 'checked' : '' }}
                            class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                            before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                    </label>
                </div>
                <div class="space-y-6">
                    <x-enterprise.form-group label="ABOUT TITLE" name="about_title">
                        <x-enterprise.input name="about_title" value="{{ $settings->about_title }}" placeholder="Tentang Eugine Media Group" />
                    </x-enterprise.form-group>
                    
                    <x-enterprise.form-group label="ABOUT DESCRIPTION" name="about_description">
                        <textarea name="about_description" rows="4" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-3 px-5 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px] uppercase tracking-tight shadow-inner/soft resize-none">{{ $settings->about_description }}</textarea>
                    </x-enterprise.form-group>
                </div>
                <i data-lucide="building" class="absolute -right-10 -bottom-10 w-36 h-36 text-blue-500 opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>
        </div>

        {{-- ═══════════════════════════════════════ --}}
        {{-- CONTACT SECTION --}}
        {{-- ═══════════════════════════════════════ --}}
        <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase flex items-center gap-3">
                    <i data-lucide="phone" class="w-5 h-5 text-violet-500"></i> CONTACT SECTION
                </h3>
                <label class="flex items-center gap-3 cursor-pointer">
                    <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Visible</span>
                    <input type="checkbox" name="visibility_contact" value="1" {{ ($settings->section_visibility['contact'] ?? true) ? 'checked' : '' }}
                        class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                        before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                </label>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <x-enterprise.form-group label="ALAMAT" name="contact_address">
                    <x-enterprise.input name="contact_address" value="{{ $settings->contact_address }}" placeholder="Jl. Example No. 123, Kota" />
                </x-enterprise.form-group>
                <x-enterprise.form-group label="TELEPON" name="contact_phone">
                    <x-enterprise.input name="contact_phone" value="{{ $settings->contact_phone }}" placeholder="021-1234567" />
                </x-enterprise.form-group>
                <x-enterprise.form-group label="EMAIL" name="contact_email">
                    <x-enterprise.input name="contact_email" value="{{ $settings->contact_email }}" placeholder="info@euginemediagroup.com" />
                </x-enterprise.form-group>
                <x-enterprise.form-group label="WHATSAPP" name="contact_whatsapp">
                    <x-enterprise.input name="contact_whatsapp" value="{{ $settings->contact_whatsapp }}" placeholder="6281234567890" />
                </x-enterprise.form-group>
            </div>
            <i data-lucide="at-sign" class="absolute -right-10 -bottom-10 w-36 h-36 text-violet-500 opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
        </x-enterprise.premium-card>

        {{-- ═══════════════════════════════════════ --}}
        {{-- PRICING SECTION (INFO ONLY) --}}
        {{-- ═══════════════════════════════════════ --}}
        <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase flex items-center gap-3">
                    <i data-lucide="credit-card" class="w-5 h-5 text-emerald-500"></i> PRICING SECTION
                </h3>
                <label class="flex items-center gap-3 cursor-pointer">
                    <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Visible</span>
                    <input type="checkbox" name="visibility_pricing" value="1" {{ ($settings->section_visibility['pricing'] ?? true) ? 'checked' : '' }}
                        class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                        before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                </label>
            </div>
            <div class="p-6 bg-emerald-50 border border-emerald-200 rounded-[2rem] flex items-center gap-5">
                <div class="w-12 h-12 bg-white border border-emerald-200 rounded-2xl flex items-center justify-center text-emerald-500 shadow-sm shrink-0">
                    <i data-lucide="package" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="text-[11px] font-montserrat font-black text-emerald-700 uppercase tracking-tight mb-1">Dikelola Otomatis</p>
                    <p class="text-[10px] font-montserrat font-bold text-emerald-600 leading-relaxed uppercase opacity-80">
                        Konten Pricing diambil langsung dari menu <strong>Paket Internet</strong>. Edit paket di sana untuk memperbarui pricing di landing page.
                    </p>
                </div>
            </div>
        </x-enterprise.premium-card>

        {{-- ═══════════════════════════════════════ --}}
        {{-- TESTIMONIALS SECTION --}}
        {{-- ═══════════════════════════════════════ --}}
        <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group" x-data="{ testimonials: {{ json_encode($settings->testimonials) }} }">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase flex items-center gap-3">
                    <i data-lucide="message-square-quote" class="w-5 h-5 text-warning-amber"></i> TESTIMONIALS
                    <span class="text-[10px] font-montserrat font-bold text-slate-400 normal-case" x-text="'(' + testimonials.length + ' items)'"></span>
                </h3>
                <div class="flex items-center gap-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <span class="text-[9px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Visible</span>
                        <input type="checkbox" name="visibility_testimonials" value="1" {{ ($settings->section_visibility['testimonials'] ?? true) ? 'checked' : '' }}
                            class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                            before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                    </label>
                </div>
            </div>

            <div class="space-y-4">
                <template x-for="(item, index) in testimonials" :key="index">
                    <div class="p-5 bg-white border border-slate-200/60 rounded-[2rem] shadow-sm">
                        <div class="flex items-start gap-4">
                            <template x-if="item.name">
                                <div class="w-10 h-10 bg-brand-indigo/10 rounded-xl flex items-center justify-center text-brand-indigo font-montserrat font-black text-[11px] shrink-0" x-text="item.name.split(' ').map(n => n[0]).join('')"></div>
                            </template>
                            <div class="flex-1 grid grid-cols-1 lg:grid-cols-3 gap-3">
                                <div>
                                    <label class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest block mb-1">Nama</label>
                                    <input type="text" :name="'testimonials[name][' + index + ']'" x-model="item.name" 
                                        class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-2 px-3 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px] uppercase tracking-tight">
                                </div>
                                <div>
                                    <label class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest block mb-1">Pilih Paket</label>
                                    <select :name="'testimonials[packageName][' + index + ']'" x-model="item.packageName"
                                        class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-2 px-3 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px] uppercase tracking-tight">
                                        <option value="">-- Pilih Paket --</option>
                                        @foreach($availablePackages as $pkg)
                                            <option value="{{ $pkg->name }}">{{ $pkg->name }} (Rp {{ number_format($pkg->price, 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" @click="testimonials.splice(index, 1)" class="px-4 h-9 bg-red-50 text-red-500 border border-red-200 font-montserrat font-black text-[8px] uppercase tracking-widest rounded-xl hover:bg-red-100 transition-all flex items-center gap-1.5">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 ml-14">
                            <label class="text-[8px] font-montserrat font-black text-slate-400 uppercase tracking-widest block mb-1">Quote</label>
                            <textarea :name="'testimonials[quote][' + index + ']'" x-model="item.quote" rows="2"
                                class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-xl py-2 px-3 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[10px] tracking-tight resize-none"></textarea>
                        </div>
                    </div>
                </template>
            </div>

            <button type="button" @click="testimonials.push({ name: '', packageName: '', quote: '' })"
                class="mt-4 w-full py-3 border-2 border-dashed border-slate-300 rounded-[2rem] text-slate-400 hover:border-brand-indigo hover:text-brand-indigo transition-all font-montserrat font-black text-[10px] uppercase tracking-widest flex items-center justify-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Testimoni
            </button>
            
            <i data-lucide="quote" class="absolute -right-10 -bottom-10 w-36 h-36 text-warning-amber opacity-[0.02] pointer-events-none rotate-12"></i>
        </x-enterprise.premium-card>

        {{-- ═══════════════════════════════════════ --}}
        {{-- SECTION VISIBILITY TOGGLES --}}
        {{-- ═══════════════════════════════════════ --}}
        <x-enterprise.premium-card class="p-8 border-slate-200/60 shadow-layered-indigo/5">
            <h3 class="text-[13px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-6 flex items-center gap-3">
                <i data-lucide="toggle-right" class="w-5 h-5 text-slate-500"></i> SECTION TOGGLES
            </h3>
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                    $toggleSections = [
                        'logo-carousel' => ['icon' => 'image', 'label' => 'Logo Carousel', 'color' => 'text-pink-500'],
                    ];
                @endphp
                @foreach($toggleSections as $key => $sec)
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i data-lucide="{{ $sec['icon'] }}" class="w-4 h-4 {{ $sec['color'] }}"></i>
                            <span class="text-[10px] font-montserrat font-black text-saas-text-heading uppercase tracking-widest">{{ $sec['label'] }}</span>
                        </div>
                        <label class="cursor-pointer">
                            <input type="checkbox" name="visibility_{{ str_replace('-', '_', $key) }}" value="1" {{ ($settings->section_visibility[$key] ?? true) ? 'checked' : '' }}
                                class="w-10 h-5 rounded-full appearance-none bg-slate-200 checked:bg-brand-indigo transition-colors cursor-pointer relative
                                before:content-[''] before:absolute before:w-4 before:h-4 before:rounded-full before:bg-white before:top-0.5 before:left-0.5 before:transition-transform checked:before:translate-x-5 before:shadow-sm">
                        </label>
                    </div>
                @endforeach
            </div>
        </x-enterprise.premium-card>
    </form>

    {{-- Visual Finality --}}
    <div class="p-8 bg-slate-900 border border-slate-800 rounded-[2.5rem] relative overflow-hidden group shadow-2xl">
        <div class="flex items-start gap-6 relative z-10">
            <div class="w-12 h-12 bg-brand-indigo/10 border border-brand-indigo/20 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm shrink-0">
                <i data-lucide="rocket" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="text-[13px] font-montserrat font-black text-white uppercase tracking-tight mb-2">Draft → Preview → Publish</h4>
                <p class="text-[10px] font-montserrat font-bold text-slate-400 leading-relaxed uppercase opacity-80 max-w-2xl">
                    Simpan Draft untuk menyimpan perubahan tanpa mengubah landing page publik. Gunakan Preview untuk melihat hasilnya di tab baru. Klik Publish untuk menerapkan perubahan ke landing page yang dilihat pengunjung.
                </p>
            </div>
            <button type="button" @click="publishContent()" class="px-8 h-9 bg-brand-indigo text-white font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl shadow-glow-indigo hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
                <i data-lucide="rocket" class="w-3.5 h-3.5"></i> PUBLISH
            </button>
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-brand-indigo/[0.03] to-transparent animate-shimmer pointer-events-none"></div>
    </div>
</div>

@push('scripts')
<script>
    function publishContent() {
        Swal.fire({
            title: 'Publish ke Landing Page?',
            text: 'Konten akan langsung tampil di halaman publik.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Publish!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#6366f1',
        }).then((result) => {
            if (result.isConfirmed) {
                const mainForm = document.getElementById('homepage-form');
                for (const [key, value] of formData.entries()) {
                    if (key === '_token') continue;
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    publishForm.appendChild(input);
                }
                
                publishForm.submit();
            }
        });
    }
</script>
@endpush
@endsection
