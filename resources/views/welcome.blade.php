<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $homepage['homepage_hero_h1'] ?? 'Eugine Media Group' }} - {{ $homepage['homepage_tagline'] ?? 'IT and Network Solution' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --pure-white: #ffffff; --brand-indigo: #4f46e5; }
        body { font-family: 'Geist', sans-serif !important; background-color: var(--pure-white); color: #0f172a; }
        .font-headings { font-family: 'Outfit', sans-serif !important; }
        
        /* Fixed Sovereign Header (Absolute Top) */
        .glass-header-fixed {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            border-bottom: 1px solid rgba(79, 70, 229, 0.05);
            z-index: 9999 !important;
        }

        /* Geometric Symmetry: Equal Card Heights */
        .card-symmetry {
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: all 0.6s cubic-bezier(0.19, 1, 0.22, 1);
        }
        .card-symmetry-content { flex-grow: 1; }

        .indigo-lift-tactical {
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.5s ease;
        }
        .indigo-lift-tactical:hover {
            transform: translateY(-12px);
            border: 1px solid rgba(79, 70, 229, 0.15);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.05), 0 0 20px rgba(79, 70, 229, 0.05);
        }

        /* Pulse Core */
        @keyframes pulse-indigo-soft {
            0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.4); }
            70% { box-shadow: 0 0 0 25px rgba(79, 70, 229, 0); }
            100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
        }
        .btn-pulse-premium { animation: pulse-indigo-soft 2.5s infinite; }

        .hero-title-precision {
            font-size: clamp(3.5rem, 11vw, 9.5rem);
            line-height: 0.82;
            letter-spacing: -0.07em;
            font-weight: 950;
        }

        .visual-sunlight {
            background-color: var(--pure-white);
            background-image: 
                linear-gradient(to bottom, rgba(255, 255, 255, 0), rgba(255, 255, 255, 1)), 
                url('{{ asset('assets/images/hero/light_v5.png') }}');
            background-size: cover;
            background-position: center;
        }

        .silhouette-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(79, 70, 229, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(79, 70, 229, 0.1);
            color: var(--brand-indigo);
            opacity: 0.5;
        }

        /* Mobile Menu */
        #mobile-menu.active { transform: translateX(0); opacity: 1; pointer-events: auto; }
    </style>
</head>
<body class="antialiased selection:bg-brand-indigo/10 selection:text-brand-indigo overflow-x-hidden">
    
    <!-- Header: Absolute Sovereignty (z-[9999]) -->
    <nav class="fixed top-0 w-full glass-header-fixed px-6 md:px-12 h-20 flex items-center justify-between">
        <div class="flex items-center gap-4 group cursor-pointer z-[10001]">
            <div class="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-brand-indigo flex items-center justify-center shadow-xl shadow-brand-indigo/30 transition-transform group-hover:rotate-6">
                <i data-lucide="shield-check" class="w-6 h-6 text-white text-brand-indigo"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-base md:text-xl font-headings font-black text-slate-900 tracking-tighter uppercase leading-none">Eugine Media Group</span>
                <span class="text-[8px] md:text-[9px] font-black text-brand-indigo uppercase tracking-[0.4em] md:tracking-[0.55em] mt-1.5">{{ $homepage['homepage_tagline'] ?? 'IT and Network Solution' }}</span>
            </div>
        </div>

        <!-- Desktop Core -->
        <div class="hidden lg:flex items-center gap-14">
            <a href="#layanan" class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Layanan</a>
            <a href="#paket" class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Produk</a>
            <a href="#testimoni" class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Testimoni</a>
            <div class="h-6 w-px bg-slate-200"></div>
            <a href="{{ route('customer.login') }}" class="px-10 py-4 rounded-2xl bg-slate-950 text-white hover:bg-brand-indigo transition-all font-headings font-black uppercase text-[10px] tracking-widest shadow-2xl hover:scale-105 active:scale-95 duration-300">
                 Login Akun
            </a>
        </div>

        <!-- Mobile Trigger -->
        <button id="mobile-trigger" class="lg:hidden w-10 h-10 flex items-center justify-center text-slate-900 z-[10001]">
            <i data-lucide="menu" class="w-7 h-7"></i>
        </button>
    </nav>

    <!-- Mobile Drawer Hub -->
    <div id="mobile-menu" class="fixed inset-0 bg-white z-[10000] flex flex-col items-center justify-center gap-12 transition-all duration-500 transform translate-x-full opacity-0 pointer-events-none lg:hidden">
        <a href="#layanan" class="text-2xl font-headings font-black text-slate-900 uppercase tracking-widest mobile-link">Layanan</a>
        <a href="#paket" class="text-2xl font-headings font-black text-slate-900 uppercase tracking-widest mobile-link">Paket</a>
        <a href="#testimoni" class="text-2xl font-headings font-black text-slate-900 uppercase tracking-widest mobile-link">Testimoni</a>
        <a href="{{ route('customer.login') }}" class="px-12 py-5 rounded-2xl bg-brand-indigo text-white font-headings font-black uppercase text-sm tracking-widest mt-6 shadow-2xl">
            Customer Portal
        </a>
    </div>

    <!-- Hero: Precision Impact -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 visual-sunlight overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 text-center space-y-16">
            <div data-aos="fade-down" class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-slate-900/5 border border-brand-indigo/10 backdrop-blur-3xl">
                <div class="w-2.5 h-2.5 rounded-full bg-brand-indigo animate-ping"></div>
                <span class="text-[9px] md:text-[10px] font-black text-brand-indigo uppercase tracking-[0.8em]">Precision Protocol Ready</span>
            </div>
            
            <h1 data-aos="zoom-out-up" data-aos-duration="1500" class="hero-title-precision font-headings italic text-slate-950">
                <span class="block opacity-95 mb-6">{{ $homepage['homepage_hero_h1'] ?? 'KONEKTIVITAS' }}</span>
                <span class="block text-brand-indigo">TANPA BATAS</span>
            </h1>
            
            <p data-aos="fade-up" data-aos-delay="400" class="text-xl md:text-3xl text-slate-500 max-w-4xl mx-auto leading-relaxed font-bold tracking-tight">
                {{ $homepage['homepage_hero_desc'] ?? 'Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical.' }}
            </p>
            
            <div data-aos="fade-up" data-aos-delay="600" class="flex flex-col md:flex-row gap-8 md:gap-10 justify-center items-center pt-10">
                <a href="#paket" class="w-full md:w-auto px-16 py-8 rounded-2xl bg-brand-indigo text-white font-headings font-black uppercase tracking-widest text-[11px] shadow-3xl shadow-brand-indigo/30 transition-all btn-pulse-premium">
                    {{ $homepage['homepage_cta_primary'] ?? 'Masuk Layanan' }}
                </a>
                <a href="{{ route('order.track') }}" class="w-full md:w-auto px-16 py-8 rounded-2xl bg-white border-2 border-slate-100 text-slate-950 font-headings font-black uppercase tracking-widest text-[11px] hover:border-brand-indigo transition-all shadow-xl">
                    {{ $homepage['homepage_cta_secondary'] ?? 'Lacak Pesanan' }}
                </a>
            </div>
        </div>
    </section>

    <!-- Services: Sequential Symmetry Hub -->
    <section id="layanan" class="py-40 md:py-52 bg-white relative">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-16">
                <!-- Card 1 -->
                <div data-aos="fade-up" data-aos-delay="100" class="card-symmetry bg-white p-12 md:p-14 rounded-[4.5rem] indigo-lift-tactical">
                    <div class="card-symmetry-content space-y-10">
                        <div class="w-16 h-16 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center">
                            <i data-lucide="zap" class="w-8 h-8 text-brand-indigo"></i>
                        </div>
                        <div class="space-y-6">
                            <h3 class="text-2xl font-headings font-black text-slate-950 uppercase italic tracking-tighter leading-none">Hyper-Speed</h3>
                            <p class="text-[13px] text-slate-500 leading-relaxed font-bold uppercase tracking-wide">Backbone fiber optik dengan latensi ultra-rendah untuk operasional real-time.</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 (Inverted) -->
                <div data-aos="fade-up" data-aos-delay="200" class="card-symmetry bg-slate-950 p-12 md:p-14 rounded-[4.5rem] shadow-3xl shadow-slate-950/20 relative overflow-hidden group">
                    <div class="card-symmetry-content space-y-10 relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-lg shadow-brand-indigo/30 group-hover:scale-110 transition-transform">
                            <i data-lucide="activity" class="w-8 h-8 text-white"></i>
                        </div>
                        <div class="space-y-6">
                            <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter leading-none">Ultra Uptime</h3>
                            <p class="text-[13px] text-slate-400 leading-relaxed font-bold uppercase tracking-wide">Pemantauan proaktif 24/7 menjamin stabilitas node infrastruktur Anda.</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div data-aos="fade-up" data-aos-delay="300" class="card-symmetry bg-white p-12 md:p-14 rounded-[4.5rem] indigo-lift-tactical">
                    <div class="card-symmetry-content space-y-10">
                        <div class="w-16 h-16 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-8 h-8 text-brand-indigo"></i>
                        </div>
                        <div class="space-y-6">
                            <h3 class="text-2xl font-headings font-black text-slate-950 uppercase italic tracking-tighter leading-none">Security Elite</h3>
                            <p class="text-[13px] text-slate-500 leading-relaxed font-bold uppercase tracking-wide">Arsitektur berlapis menjaga integritas dan keamanan data digital Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing: Absolute Horizontal Matrix -->
    <section id="paket" class="py-40 md:py-52 bg-slate-50/50 relative border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-36 gap-12" data-aos="fade-right">
                <div class="space-y-8">
                    <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[1em] block">Digital Access Node Matrix</span>
                    <h2 class="hero-title-precision text-slate-950 !text-6xl md:!text-9xl underline decoration-brand-indigo/10 underline-offset-[25px] italic uppercase leading-none">PAKET</h2>
                </div>
                <p class="text-slate-500 max-w-sm font-black uppercase text-[11px] tracking-[0.3em] leading-relaxed italic opacity-70">Arsitektur paket internet premium yang dirancang untuk performa tak tertandingi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 items-stretch">
                @forelse($packages ?? [] as $index => $package)
                @php $isPopular = $index === 1; @endphp
                <div data-aos="fade-up" data-aos-delay="{{ $index * 150 }}" class="card-symmetry bg-white rounded-[4.5rem] p-16 indigo-lift-tactical {{ $isPopular ? 'ring-2 ring-brand-indigo/10 bg-white' : '' }}">
                    <div class="card-symmetry-content space-y-12">
                        <div class="flex justify-between items-start border-b border-slate-50 pb-8">
                            <div class="space-y-4">
                                <h3 class="text-4xl font-headings font-black text-slate-950 uppercase italic tracking-tighter leading-none">{{ $package->name }}</h3>
                                <span class="text-[11px] font-black text-brand-indigo uppercase tracking-[0.4em] block">{{ $package->description ?? 'Executive Access' }}</span>
                            </div>
                            @if($isPopular)
                            <div class="w-11 h-11 rounded-2xl bg-brand-indigo flex items-center justify-center text-white shadow-lg">
                                <i data-lucide="zap" class="w-6 h-6"></i>
                            </div>
                            @endif
                        </div>

                        <div class="flex items-baseline gap-4">
                            <span class="text-8xl font-headings font-black text-slate-900 tracking-tighter italic">Rp {{ number_format($package->price / 1000, 0) }}K</span>
                            <span class="text-[14px] font-black text-slate-400 uppercase tracking-widest">/ BLN</span>
                        </div>

                        <ul class="space-y-8 pt-8">
                            <li class="flex items-center gap-6 group/item">
                                <div class="w-3.5 h-3.5 rounded-full bg-brand-indigo shadow-glow-indigo"></div>
                                <span class="text-[14px] font-bold text-slate-700 uppercase tracking-widest">SPEED {{ $package->speed }} ENABLED</span>
                            </li>
                            <li class="flex items-center gap-6 group/item">
                                <div class="w-3.5 h-3.5 rounded-full bg-slate-100 group-hover/item:bg-brand-indigo transition-all"></div>
                                <span class="text-[14px] font-bold text-slate-500 uppercase tracking-widest leading-none italic">UNLIMITED DATA LOAD</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-20">
                        <a href="{{ route('order.create', $package) }}" class="block w-full py-8 rounded-3xl text-center font-headings font-black uppercase tracking-[0.5em] text-[12px] transition-all duration-700 {{ $isPopular ? 'bg-brand-indigo text-white shadow-3xl shadow-brand-indigo/30 btn-pulse-premium' : 'bg-slate-950 text-white hover:bg-brand-indigo' }}">
                            BELI PAKET
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-1 md:col-span-3 text-center py-40 bg-white rounded-[4.5rem] border border-slate-100">
                    <p class="text-[12px] font-black text-slate-400 uppercase tracking-[0.8em] italic">NODE DATABASE TIDAK TERDETEKSI.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials: Precision Silhouette Hub -->
    <section id="testimoni" class="py-40 md:py-52 bg-white border-y border-slate-100 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="text-center mb-36 space-y-10" data-aos="fade-down">
                <span class="text-[11px] font-black text-brand-indigo uppercase tracking-[1em] block">Verified Trust Matrix</span>
                <h2 class="hero-title-precision text-slate-950 !text-6xl md:!text-8xl italic uppercase underline decoration-brand-indigo/5 underline-offset-[25px]">APA KATA MEREKA?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-14 items-stretch">
                <!-- Testimoni 1 -->
                <div data-aos="fade-up" data-aos-delay="100" class="card-symmetry bg-white p-14 rounded-[4.5rem] indigo-lift-tactical flex flex-col justify-between group">
                    <div class="card-symmetry-content space-y-10">
                        <div class="flex justify-between items-start">
                            <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-20 group-hover:opacity-100 transition-opacity"></i>
                            <div class="flex gap-1">@for($i=0;$i<5;$i++)<i data-lucide="star" class="w-3 h-3 fill-amber-400 text-amber-400"></i>@endfor</div>
                        </div>
                        <p class="text-2xl font-bold text-slate-950 italic leading-relaxed tracking-tight group-hover:text-brand-indigo transition-colors duration-500">
                            "{{ $homepage['homepage_testimony_text_1'] ?? 'Internet paling stabil yang pernah saya gunakan.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-12 border-t border-slate-50">
                        <div class="silhouette-avatar group-hover:opacity-100 transition-opacity">
                            <i data-lucide="user" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <p class="text-[17px] font-black text-slate-950 uppercase tracking-tighter leading-none mb-2">{{ $homepage['homepage_testimony_name_1'] ?? 'Andi Wijaya' }}</p>
                            <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.3em] flex items-center gap-2"><i data-lucide="shield" class="w-3 h-3"></i> Verified Hub</span>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 2 -->
                <div data-aos="fade-up" data-aos-delay="200" class="card-symmetry bg-brand-indigo/[0.03] p-14 rounded-[4.5rem] flex flex-col justify-between border-2 border-brand-indigo/10 group shadow-3xl shadow-brand-indigo/5">
                    <div class="card-symmetry-content space-y-10">
                        <div class="flex justify-between items-start">
                            <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-50 group-hover:opacity-100 transition-opacity"></i>
                            <div class="flex gap-1">@for($i=0;$i<5;$i++)<i data-lucide="star" class="w-3 h-3 fill-amber-400 text-amber-400"></i>@endfor</div>
                        </div>
                        <p class="text-2xl font-bold text-slate-950 italic leading-relaxed tracking-tight group-hover:text-brand-indigo transition-colors duration-500">
                            "{{ $homepage['homepage_testimony_text_2'] ?? 'Sangat membantu operasional bisnis cafe saya.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-12 border-t border-brand-indigo/10">
                        <div class="silhouette-avatar bg-white border-brand-indigo/20 opacity-100 shadow-xl">
                            <i data-lucide="user" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <p class="text-[17px] font-black text-slate-950 uppercase tracking-tighter leading-none mb-2">{{ $homepage['homepage_testimony_name_2'] ?? 'Siska Pratama' }}</p>
                            <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.3em] flex items-center gap-2 font-black italic"><i data-lucide="award" class="w-3 h-3"></i> Mission Critical Client</span>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 3 -->
                <div data-aos="fade-up" data-aos-delay="300" class="card-symmetry bg-white p-14 rounded-[4.5rem] indigo-lift-tactical flex flex-col justify-between group">
                    <div class="card-symmetry-content space-y-10">
                        <div class="flex justify-between items-start">
                            <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-20 group-hover:opacity-100 transition-opacity"></i>
                            <div class="flex gap-1">@for($i=0;$i<5;$i++)<i data-lucide="star" class="w-3 h-3 fill-amber-400 text-amber-400"></i>@endfor</div>
                        </div>
                        <p class="text-2xl font-bold text-slate-950 italic leading-relaxed tracking-tight group-hover:text-brand-indigo transition-colors duration-500">
                            "{{ $homepage['homepage_testimony_text_3'] ?? 'Koneksi tanpa hambatan untuk gaming dan streaming.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-12 border-t border-slate-50">
                        <div class="silhouette-avatar group-hover:opacity-100 transition-opacity">
                            <i data-lucide="user" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <p class="text-[17px] font-black text-slate-950 uppercase tracking-tighter leading-none mb-2">{{ $homepage['homepage_testimony_name_3'] ?? 'Rizky Ramadhan' }}</p>
                            <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.3em] flex items-center gap-2"><i data-lucide="check-circle" class="w-3 h-3"></i> Verified Hub</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Professional Core Footer (Indigo-Precision) -->
    <footer class="bg-white py-40 md:py-52 relative overflow-hidden border-t border-slate-50">
        <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10 flex flex-col md:flex-row justify-between items-start gap-24">
            <div class="space-y-12 max-w-sm">
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-14 h-14 rounded-2xl bg-slate-950 flex items-center justify-center shadow-3xl group-hover:bg-brand-indigo transition-all duration-700">
                        <i data-lucide="shield-check" class="w-8 h-8 text-white"></i>
                    </div>
                    <span class="text-3xl font-headings font-black text-slate-950 uppercase italic tracking-tighter">Eugine Media Group</span>
                </div>
                <p class="text-[15px] text-slate-500 font-bold uppercase tracking-[0.1em] leading-relaxed italic opacity-70">
                    Arsitektur konektivitas mutakhir untuk era digital. Managed infrastructure for high-performance IT and Network solutions world-wide.
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-24">
                <div>
                    <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.8em] mb-12">Portal Core</h4>
                    <ul class="space-y-8 text-[12px] font-black text-slate-700 uppercase tracking-[0.25em]">
                        <li><a href="{{ route('admin.login') }}" class="hover:text-brand-indigo transition-all">NOC TERMINAL</a></li>
                        <li><a href="{{ route('customer.login') }}" class="hover:text-brand-indigo transition-all">BILLING VAULT</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.8em] mb-12">Communication</h4>
                    <ul class="space-y-8 text-[12px] font-black text-slate-700 uppercase tracking-[0.25em]">
                        <li><a href="https://wa.me/{{ companyPhone() }}" class="hover:text-slate-950">WHATSAPP DISPATCH</a></li>
                        <li><a href="mailto:{{ companyEmail() }}" class="hover:text-slate-950">OFFICIAL SECURE MAIL</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 md:px-12 mt-40 pt-20 border-t border-slate-50 flex flex-col md:flex-row justify-between items-center gap-10">
            <span class="text-[10px] font-black text-slate-300 uppercase tracking-[0.6em]">&copy; {{ date('Y') }} EUGINE MEDIA GROUP. SYMMETRY PROTOCOL READY.</span>
            <div class="flex items-center gap-4 px-6 py-2.5 rounded-full bg-slate-50 border border-slate-100">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse shadow-glow"></div>
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-[1.2em]">PLATFORM_OPTIMIZED</span>
            </div>
        </div>
    </footer>

    <!-- Lucide & AOS Initialization -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        AOS.init({ duration: 1500, once: true, easing: 'ease-out-quint' });

        // Mobile Menu Logic
        const trigger = document.getElementById('mobile-trigger');
        const menu = document.getElementById('mobile-menu');
        const links = document.querySelectorAll('.mobile-link');

        const toggleMenu = () => {
            menu.classList.toggle('active');
            const icon = trigger.querySelector('i');
            if(menu.classList.contains('active')) {
                icon.setAttribute('data-lucide', 'x');
                document.body.style.overflow = 'hidden';
            } else {
                icon.setAttribute('data-lucide', 'menu');
                document.body.style.overflow = 'auto';
            }
            lucide.createIcons();
        };

        trigger.addEventListener('click', toggleMenu);
        links.forEach(link => link.addEventListener('click', toggleMenu));
    </script>
</body>
</html>
