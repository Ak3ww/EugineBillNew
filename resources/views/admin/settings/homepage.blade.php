@extends('layouts.enterprise.admin')

@section('title', 'Content Matrix: Landing Page')
@section('page-title-prefix', 'Marketing')
@section('page-title-suffix', 'Beranda')

@section('topbar-actions')
    <div class="flex items-center gap-3">
        <button type="button" @click="document.getElementById('homepage-form').submit()" class="px-8 h-9 bg-brand-indigo text-white font-montserrat font-black text-[9px] uppercase tracking-widest rounded-xl shadow-glow-indigo hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
            <i data-lucide="save" class="w-3.5 h-3.5"></i> COMMIT_CONTENT_STATE
        </button>
    </div>
@endsection

@section('content')
<div class="space-y-12 animate-in fade-in slide-in-from-bottom-5 duration-700 pb-24">

    <!-- Directive Indicator -->
    <div class="p-8 bg-brand-indigo/5 border border-brand-indigo/10 rounded-[2.5rem] flex items-center gap-6">
        <div class="w-14 h-14 bg-white border border-brand-indigo/10 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm">
            <i data-lucide="layout-template" class="w-7 h-7"></i>
        </div>
        <div>
            <span class="text-[10px] font-montserrat font-black text-brand-indigo uppercase tracking-[0.2em] block leading-none mb-1">Hybrid CMS Configuration</span>
            <p class="text-[13px] font-montserrat font-extrabold text-saas-text-heading uppercase tracking-tight">Kamar Editor: Kelola Wajah Terdepan Eugine Media Group</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.homepage.update') }}" method="POST" id="homepage-form" class="space-y-12">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Hero Architecture -->
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="zap" class="w-5 h-5 text-brand-indigo"></i> HERO_SECTION :: IDENTITY
                </h3>
                <div class="space-y-8 relative z-10">
                    <x-enterprise.form-group label="HERO_TITLE_H1" name="homepage_hero_h1">
                        <x-enterprise.input name="homepage_hero_h1" value="{{ $settings['homepage_hero_h1'] ?? '' }}" placeholder="KONEKTIVITAS TANPA BATAS" />
                    </x-enterprise.form-group>
                    
                    <x-enterprise.form-group label="ENTITY_TAGLINE" name="homepage_tagline">
                        <x-enterprise.input name="homepage_tagline" value="{{ $settings['homepage_tagline'] ?? '' }}" placeholder="IT and Network Solution" />
                    </x-enterprise.form-group>

                    <x-enterprise.form-group label="HERO_DESCRIPTION" name="homepage_hero_desc">
                        <textarea name="homepage_hero_desc" rows="4" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-4 px-6 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[12px] shadow-inner/soft">{{ $settings['homepage_hero_desc'] ?? '' }}</textarea>
                    </x-enterprise.form-group>
                </div>
                <i data-lucide="monitor" class="absolute -right-12 -bottom-12 w-48 h-48 text-brand-indigo opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>

            <!-- Call-to-Action Protocol -->
            <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
                <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                    <i data-lucide="mouse-pointer-2" class="w-5 h-5 text-success-emerald"></i> CALL_TO_ACTION :: PROTOCOL
                </h3>
                <div class="space-y-8 relative z-10">
                    <x-enterprise.form-group label="BTN_PRIMARY_LABEL" name="homepage_cta_primary">
                        <x-enterprise.input name="homepage_cta_primary" value="{{ $settings['homepage_cta_primary'] ?? '' }}" placeholder="Lihat Paket Internet" />
                    </x-enterprise.form-group>
                    
                    <x-enterprise.form-group label="BTN_SECONDARY_LABEL" name="homepage_cta_secondary">
                        <x-enterprise.input name="homepage_cta_secondary" value="{{ $settings['homepage_cta_secondary'] ?? '' }}" placeholder="Lacak Pesanan" />
                    </x-enterprise.form-group>

                    <div class="p-8 bg-slate-50 border border-slate-200 rounded-[2rem] space-y-4">
                        <div class="flex items-center gap-3">
                            <i data-lucide="info" class="w-4 h-4 text-slate-400"></i>
                            <span class="text-[10px] font-montserrat font-black text-slate-400 uppercase tracking-widest">Routing Insight</span>
                        </div>
                        <p class="text-[11px] font-montserrat font-bold text-slate-500 leading-relaxed uppercase opacity-70">
                            Tombol-tombol ini secara otomatis akan mengarah ke sistem paket internet dan pelacakan order yang sudah terintegrasi di dalam Eugine MEDIA GROUP.
                        </p>
                    </div>
                </div>
                <i data-lucide="navigation" class="absolute -right-12 -bottom-12 w-48 h-48 text-success-emerald opacity-[0.02] pointer-events-none rotate-12 group-hover:rotate-0 transition-transform duration-700"></i>
            </x-enterprise.premium-card>
        </div>

        <!-- Social Proof Architecture -->
        <x-enterprise.premium-card class="p-10 border-slate-200/60 shadow-layered-indigo/5 relative overflow-hidden group">
            <h3 class="text-[14px] font-montserrat font-black text-saas-text-heading tracking-tight uppercase mb-10 flex items-center gap-3">
                <i data-lucide="users" class="w-5 h-5 text-warning-amber"></i> SOCIAL_PROOF :: TESTIMONIALS
            </h3>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 relative z-10">
                <!-- Testimonial 01 -->
                <div class="p-8 bg-white border border-slate-200/60 rounded-[2.5rem] shadow-sm space-y-6">
                    <x-enterprise.form-group label="CLIENT_NAME_01" name="homepage_testimony_name_1">
                        <x-enterprise.input name="homepage_testimony_name_1" value="{{ $settings['homepage_testimony_name_1'] ?? '' }}" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="TESTIMONY_CONTENT_01" name="homepage_testimony_text_1">
                        <textarea name="homepage_testimony_text_1" rows="3" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-4 px-6 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px] uppercase tracking-tight">{{ $settings['homepage_testimony_text_1'] ?? '' }}</textarea>
                    </x-enterprise.form-group>
                </div>

                <!-- Testimonial 02 -->
                <div class="p-8 bg-white border border-slate-200/60 rounded-[2.5rem] shadow-sm space-y-6">
                    <x-enterprise.form-group label="CLIENT_NAME_02" name="homepage_testimony_name_2">
                        <x-enterprise.input name="homepage_testimony_name_2" value="{{ $settings['homepage_testimony_name_2'] ?? '' }}" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="TESTIMONY_CONTENT_02" name="homepage_testimony_text_2">
                        <textarea name="homepage_testimony_text_2" rows="3" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-4 px-6 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px] uppercase tracking-tight">{{ $settings['homepage_testimony_text_2'] ?? '' }}</textarea>
                    </x-enterprise.form-group>
                </div>

                <!-- Testimonial 03 -->
                <div class="p-8 bg-white border border-slate-200/60 rounded-[2.5rem] shadow-sm space-y-6">
                    <x-enterprise.form-group label="CLIENT_NAME_03" name="homepage_testimony_name_3">
                        <x-enterprise.input name="homepage_testimony_name_3" value="{{ $settings['homepage_testimony_name_3'] ?? '' }}" />
                    </x-enterprise.form-group>
                    <x-enterprise.form-group label="TESTIMONY_CONTENT_03" name="homepage_testimony_text_3">
                        <textarea name="homepage_testimony_text_3" rows="3" class="w-full bg-slate-50 border border-slate-200 text-saas-text-heading rounded-2xl py-4 px-6 outline-none focus:border-brand-indigo/50 transition-all font-montserrat font-extrabold text-[11px] uppercase tracking-tight">{{ $settings['homepage_testimony_text_3'] ?? '' }}</textarea>
                    </x-enterprise.form-group>
                </div>
            </div>
            <i data-lucide="quote" class="absolute -right-12 -bottom-12 w-48 h-48 text-warning-amber opacity-[0.02] pointer-events-none rotate-12"></i>
        </x-enterprise.premium-card>
    </form>

    <!-- Visual Finality -->
    <div class="p-10 bg-slate-900 border border-slate-800 rounded-[3rem] relative overflow-hidden group shadow-2xl">
        <div class="flex items-start gap-8 relative z-10">
            <div class="w-14 h-14 bg-brand-indigo/10 border border-brand-indigo/20 rounded-2xl flex items-center justify-center text-brand-indigo shadow-sm shrink-0">
                <i data-lucide="eye" class="w-7 h-7"></i>
            </div>
            <div>
                <h4 class="text-[14px] font-montserrat font-black text-white uppercase tracking-tight mb-2">Sinkronisasi Visual Berhasil</h4>
                <p class="text-[11px] font-montserrat font-bold text-slate-400 leading-relaxed uppercase opacity-80 max-w-2xl">
                    Perubahan yang Anda simpan di sini akan langsung direfleksikan di Halaman Beranda menggunakan desain Premium Tactical 3D. Pastikan teks sudah sesuai dengan visi Branding Eugine Media Group.
                </p>
            </div>
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-brand-indigo/[0.03] to-transparent animate-shimmer pointer-events-none"></div>
    </div>
</div>
@endsection
