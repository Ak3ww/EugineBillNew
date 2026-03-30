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
        
        /* Fixed Sovereign Header */
        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 9999 !important;
        }

        /* Micro-Animations */
        @keyframes pulse-indigo {
            0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.4); }
            70% { box-shadow: 0 0 0 20px rgba(79, 70, 229, 0); }
            100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
        }
        .btn-pulse { animation: pulse-indigo 2s infinite; }

        .indigo-lift {
            transition: all 0.6s cubic-bezier(0.19, 1, 0.22, 1);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .indigo-lift:hover {
            transform: translateY(-12px);
            border: 1px solid rgba(79, 70, 229, 0.2);
            box-shadow: 0 30px 60px rgba(79, 70, 229, 0.1);
        }

        .hero-title-responsive {
            font-size: clamp(3rem, 10vw, 9rem);
            line-height: 0.85;
            letter-spacing: -0.06em;
            font-weight: 950;
        }

        .sunlight-visual {
            background-color: var(--pure-white);
            background-image: 
                linear-gradient(to bottom, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 1)), 
                url('{{ asset('assets/images/hero/light_v5.png') }}');
            background-size: cover;
            background-position: center;
        }

        .verified-badge {
            background: rgba(79, 70, 229, 0.08);
            color: var(--brand-indigo);
            padding: 3px 12px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Mobile Menu State */
        #mobile-menu.active { transform: translateX(0); opacity: 1; pointer-events: auto; }
    </style>
</head>
<body class="antialiased selection:bg-brand-indigo/10 selection:text-brand-indigo overflow-x-hidden">
    
    <!-- Header: Universal Sovereign -->
    <nav class="fixed top-0 w-full glass-header px-6 md:px-12 h-20 flex items-center justify-between">
        <div class="flex items-center gap-4 group cursor-pointer z-[10001]">
            <div class="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-brand-indigo flex items-center justify-center shadow-xl shadow-brand-indigo/30 transition-transform group-hover:rotate-12">
                <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-base md:text-xl font-headings font-black text-slate-900 tracking-tighter uppercase leading-none">Eugine Media Group</span>
                <span class="text-[8px] md:text-[9px] font-black text-brand-indigo uppercase tracking-[0.3em] md:tracking-[0.45em] mt-1.5">{{ $homepage['homepage_tagline'] ?? 'IT and Network Solution' }}</span>
            </div>
        </div>

        <!-- Desktop Links -->
        <div class="hidden lg:flex items-center gap-12">
            <a href="#layanan" class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Layanan</a>
            <a href="#paket" class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Akses</a>
            <a href="#testimoni" class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Relasi</a>
            <div class="h-6 w-px bg-slate-200"></div>
            <a href="{{ route('customer.login') }}" class="px-8 py-3.5 rounded-2xl bg-slate-950 text-white hover:bg-brand-indigo transition-all font-headings font-black uppercase text-[10px] tracking-widest shadow-2xl">
                 Portal Login
            </a>
        </div>

        <!-- Mobile Trigger -->
        <button id="mobile-trigger" class="lg:hidden w-10 h-10 flex items-center justify-center text-slate-900 z-[10001]">
            <i data-lucide="menu" class="w-7 h-7"></i>
        </button>
    </nav>

    <!-- Mobile Drawer -->
    <div id="mobile-menu" class="fixed inset-0 bg-white z-[10000] flex flex-col items-center justify-center gap-12 transition-all duration-500 transform translate-x-full opacity-0 pointer-events-none lg:hidden">
        <a href="#layanan" class="text-2xl font-headings font-black text-slate-900 uppercase tracking-widest mobile-link">Layanan</a>
        <a href="#paket" class="text-2xl font-headings font-black text-slate-900 uppercase tracking-widest mobile-link">Paket</a>
        <a href="#testimoni" class="text-2xl font-headings font-black text-slate-900 uppercase tracking-widest mobile-link">Testimoni</a>
        <a href="{{ route('customer.login') }}" class="px-12 py-5 rounded-2xl bg-brand-indigo text-white font-headings font-black uppercase text-sm tracking-widest mt-6 shadow-2xl">
            Customer Portal
        </a>
    </div>

    <!-- Hero: Responsive Impact -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 sunlight-visual overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 text-center space-y-12">
            <div data-aos="fade-down" class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-slate-100 border border-slate-200 backdrop-blur-3xl">
                <div class="w-2 h-2 rounded-full bg-brand-indigo animate-pulse"></div>
                <span class="text-[9px] md:text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] md:tracking-[0.6em]">Precision Network Architecture</span>
            </div>
            
            <h1 data-aos="zoom-out-up" data-aos-duration="1500" class="hero-title-responsive font-headings italic text-slate-950">
                <span class="block opacity-95 mb-4">{{ $homepage['homepage_hero_h1'] ?? 'KONEKTIVITAS' }}</span>
                <span class="block text-brand-indigo underline decoration-brand-indigo/10 underline-offset-[10px] md:underline-offset-[25px]">TANPA BATAS</span>
            </h1>
            
            <p data-aos="fade-up" data-aos-delay="400" class="text-lg md:text-2xl text-slate-500 max-w-3xl mx-auto leading-relaxed font-bold tracking-tight">
                {{ $homepage['homepage_hero_desc'] ?? 'Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical.' }}
            </p>
            
            <div data-aos="fade-up" data-aos-delay="600" class="flex flex-col md:flex-row gap-6 md:gap-10 justify-center items-center pt-8">
                <a href="#paket" class="w-full md:w-auto px-12 py-6 rounded-2xl bg-brand-indigo text-white font-headings font-black uppercase tracking-widest text-[11px] shadow-3xl shadow-brand-indigo/30 transition-all btn-pulse">
                    {{ $homepage['homepage_cta_primary'] ?? 'Masuk Layanan' }}
                </a>
                <a href="{{ route('order.track') }}" class="w-full md:w-auto px-12 py-6 rounded-2xl bg-white border border-slate-200 text-slate-950 font-headings font-black uppercase tracking-widest text-[11px] hover:bg-slate-50 transition-all shadow-xl">
                    {{ $homepage['homepage_cta_secondary'] ?? 'Lacak Pesanan' }}
                </a>
            </div>
        </div>
        <div class="absolute bottom-16 left-1/2 -translate-x-1/2 opacity-20 hidden md:block">
            <div class="w-[1px] h-24 bg-gradient-to-b from-brand-indigo to-transparent scale-y-125"></div>
        </div>
    </section>

    <!-- Grid: Responsive Service -->
    <section id="layanan" class="py-32 md:py-52 bg-white relative">
        <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-16">
                <!-- Card 1 -->
                <div data-aos="fade-up" data-aos-delay="100" class="indigo-lift bg-white p-10 md:p-14 rounded-[3.5rem] space-y-8 flex flex-col h-full">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center">
                        <i data-lucide="zap" class="w-8 h-8 text-brand-indigo"></i>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-headings font-black text-slate-900 uppercase italic">Hyper-Speed</h3>
                        <p class="text-[13px] text-slate-500 leading-relaxed font-bold uppercase tracking-wide">Backbone fiber optik dengan latensi ultra-rendah untuk operasional real-time.</p>
                    </div>
                </div>

                <!-- Card 2 (Highlight) -->
                <div data-aos="fade-up" data-aos-delay="200" class="bg-slate-950 p-10 md:p-14 rounded-[3.5rem] space-y-8 shadow-3xl shadow-slate-950/20 flex flex-col h-full">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-lg shadow-brand-indigo/20">
                        <i data-lucide="activity" class="w-8 h-8 text-white"></i>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-headings font-black text-white uppercase italic">Ultra Reliability</h3>
                        <p class="text-[13px] text-slate-400 leading-relaxed font-bold uppercase tracking-wide">Pemantauan proaktif 24/7 menjamin uptime infrastruktur maksimal.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div data-aos="fade-up" data-aos-delay="300" class="indigo-lift bg-white p-10 md:p-14 rounded-[3.5rem] space-y-8 flex flex-col h-full">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/5 border border-brand-indigo/10 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-8 h-8 text-brand-indigo"></i>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-headings font-black text-slate-900 uppercase italic">Elite Security</h3>
                        <p class="text-[13px] text-slate-500 leading-relaxed font-bold uppercase tracking-wide">Perlindungan berlapis menjaga integritas dan keamanan aset digital Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing: Matrix Grid -->
    <section id="paket" class="py-32 md:py-52 bg-slate-50/50 relative border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-24 md:mb-36 gap-10" data-aos="fade-right">
                <div class="space-y-6">
                    <span class="text-[11px] font-black text-brand-indigo uppercase tracking-[0.8em] block">Digital Access Node</span>
                    <h2 class="hero-title-responsive !text-5xl md:!text-8xl italic uppercase text-slate-950">PRODUK</h2>
                </div>
                <p class="text-slate-500 max-w-sm font-black uppercase text-[11px] tracking-[0.2em] leading-relaxed italic opacity-70">Standar konektivitas mutakhir untuk era operasional digital.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 md:gap-14">
                @forelse($packages ?? [] as $index => $package)
                @php $isPopular = $index === 1; @endphp
                <div data-aos="fade-up" data-aos-delay="{{ $index * 150 }}" class="indigo-lift bg-white rounded-[4rem] p-10 md:p-14 flex flex-col justify-between h-full group {{ $isPopular ? 'ring-2 ring-brand-indigo/10 shadow-3xl shadow-brand-indigo/5' : '' }}">
                    <div class="space-y-10">
                        <div class="flex justify-between items-start border-b border-slate-50 pb-8">
                            <div class="space-y-3">
                                <h3 class="text-3xl font-headings font-black text-slate-950 uppercase italic tracking-tighter">{{ $package->name }}</h3>
                                <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.4em] block">{{ $package->description ?? 'Executive Access' }}</span>
                            </div>
                            @if($isPopular)
                            <div class="w-10 h-10 rounded-2xl bg-brand-indigo flex items-center justify-center text-white shadow-lg">
                                <i data-lucide="zap" class="w-5 h-5"></i>
                            </div>
                            @endif
                        </div>

                        <div class="flex items-baseline gap-3">
                            <span class="text-6xl md:text-7xl font-headings font-black text-slate-900 tracking-tighter italic">Rp {{ number_format($package->price / 1000, 0) }}K</span>
                            <span class="text-xs font-black text-slate-400 uppercase tracking-widest">/ BLN</span>
                        </div>

                        <ul class="space-y-8">
                            <li class="flex items-center gap-5">
                                <div class="w-2.5 h-2.5 rounded-full bg-brand-indigo"></div>
                                <span class="text-[13px] font-bold text-slate-700 uppercase tracking-widest">MAX {{ $package->speed }} ENABLED</span>
                            </li>
                            <li class="flex items-center gap-5">
                                <div class="w-2.5 h-2.5 rounded-full bg-slate-100"></div>
                                <span class="text-[13px] font-bold text-slate-500 uppercase tracking-widest leading-none">UNLIMITED DATABASE LOAD</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-14">
                        <a href="{{ route('order.create', $package) }}" class="block w-full py-7 rounded-3xl text-center font-headings font-black uppercase tracking-[0.4em] text-[10px] transition-all duration-400 {{ $isPopular ? 'bg-brand-indigo text-white shadow-2xl' : 'bg-slate-900 text-white hover:bg-brand-indigo shadow-xl' }}">
                            BELI PAKET
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-1 md:col-span-3 text-center py-32 bg-white rounded-[4rem] border border-slate-100">
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.8em]">NODE PAKET TIDAK DITEMUKAN.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials: Responsive Proof -->
    <section id="testimoni" class="py-32 md:py-52 bg-white border-y border-slate-100 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <div class="text-center mb-24 md:mb-32 space-y-6" data-aos="fade-down">
                <span class="text-[11px] font-black text-brand-indigo uppercase tracking-[1em] block mb-4">Relational Trust Node</span>
                <h2 class="hero-title-responsive !text-4xl md:!text-7xl italic uppercase text-slate-950">APA KATA MEREKA?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                <!-- Testimoni 1 -->
                <div data-aos="fade-up" data-aos-delay="100" class="indigo-lift bg-white p-10 md:p-14 rounded-[3.5rem] flex flex-col justify-between h-full group">
                    <div class="space-y-8">
                        <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-30 group-hover:opacity-100 transition-opacity"></i>
                        <p class="text-xl font-bold text-slate-900 italic leading-relaxed tracking-tight group-hover:text-brand-indigo transition-colors">
                            "{{ $homepage['homepage_testimony_text_1'] ?? 'Internet paling stabil yang pernah saya gunakan.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-10 border-t border-slate-50">
                        <img src="https://i.pravatar.cc/150?u=andi01" class="w-14 h-14 rounded-full border-4 border-white shadow-xl" alt="Andi">
                        <div>
                            <p class="text-base font-black text-slate-900 uppercase tracking-tighter leading-none mb-2">{{ $homepage['homepage_testimony_name_1'] ?? 'Andi Wijaya' }}</p>
                            <span class="verified-badge"><i data-lucide="check-circle" class="w-3 h-3"></i> Verified Hub</span>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 2 -->
                <div data-aos="fade-up" data-aos-delay="200" class="indigo-lift bg-brand-indigo/[0.03] p-10 md:p-14 rounded-[3.5rem] flex flex-col justify-between h-full border-brand-indigo/10 group shadow-3xl shadow-brand-indigo/5">
                    <div class="space-y-8">
                        <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-60 group-hover:opacity-100 transition-opacity"></i>
                        <p class="text-xl font-bold text-slate-900 italic leading-relaxed tracking-tight">
                            "{{ $homepage['homepage_testimony_text_2'] ?? 'Sangat membantu operasional bisnis cafe saya.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-10 border-t border-slate-100">
                        <img src="https://i.pravatar.cc/150?u=siska02" class="w-14 h-14 rounded-full border-4 border-white shadow-xl shadow-brand-indigo/20" alt="Siska">
                        <div>
                            <p class="text-base font-black text-slate-900 uppercase tracking-tighter leading-none mb-2">{{ $homepage['homepage_testimony_name_2'] ?? 'Siska Pratama' }}</p>
                            <span class="verified-badge"><i data-lucide="award" class="w-3 h-3"></i> Strategic Partner</span>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 3 -->
                <div data-aos="fade-up" data-aos-delay="300" class="indigo-lift bg-white p-10 md:p-14 rounded-[3.5rem] flex flex-col justify-between h-full group">
                    <div class="space-y-8">
                        <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-30 group-hover:opacity-100 transition-opacity"></i>
                        <p class="text-xl font-bold text-slate-900 italic leading-relaxed tracking-tight">
                            "{{ $homepage['homepage_testimony_text_3'] ?? 'Koneksi tanpa hambatan untuk gaming dan streaming 4K.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-10 border-t border-slate-50">
                        <img src="https://i.pravatar.cc/150?u=rizky03" class="w-14 h-14 rounded-full border-4 border-white shadow-xl" alt="Rizky">
                        <div>
                            <p class="text-base font-black text-slate-900 uppercase tracking-tighter leading-none mb-2">{{ $homepage['homepage_testimony_name_3'] ?? 'Rizky Ramadhan' }}</p>
                            <span class="verified-badge"><i data-lucide="check-circle" class="w-3 h-3"></i> Home Priority</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer: Responsive Hub -->
    <footer class="bg-white py-32 md:py-48 relative overflow-hidden border-t border-slate-50">
        <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10 flex flex-col md:flex-row justify-between items-start gap-20">
            <div class="space-y-12 max-w-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-slate-950 flex items-center justify-center shadow-lg">
                        <i data-lucide="shield-check" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-2xl md:text-3xl font-headings font-black text-slate-900 uppercase tracking-tighter">Eugine Media Group</span>
                </div>
                <p class="text-sm text-slate-500 font-bold uppercase tracking-[0.1em] leading-loose italic opacity-60">
                    Arsitektur konektivitas mutakhir untuk era digital. Managed infrastructure for IT and Network solutions.
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-12 md:gap-24">
                <div>
                    <h4 class="text-[10px] md:text-[11px] font-black text-slate-400 uppercase tracking-[0.8em] mb-10 md:mb-12">Vault Hub</h4>
                    <ul class="space-y-6 text-[11px] md:text-[12px] font-black text-slate-700 uppercase tracking-[0.25em]">
                        <li><a href="{{ route('admin.login') }}" class="hover:text-brand-indigo transition-all">NOC HUB</a></li>
                        <li><a href="{{ route('customer.login') }}" class="hover:text-brand-indigo transition-all">BILLING LOGIN</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[10px] md:text-[11px] font-black text-slate-400 uppercase tracking-[0.8em] mb-10 md:mb-12">Support</h4>
                    <ul class="space-y-6 text-[11px] md:text-[12px] font-black text-slate-700 uppercase tracking-[0.25em]">
                        <li><a href="https://wa.me/{{ companyPhone() }}" class="hover:text-slate-950">WHATSAPP</a></li>
                        <li><a href="mailto:{{ companyEmail() }}" class="hover:text-slate-950">EMAIL HUB</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 md:px-12 mt-32 md:mt-40 pt-16 border-t border-slate-50 flex flex-col md:flex-row justify-between items-center gap-10">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em] text-center md:text-left">&copy; {{ date('Y') }} EUGINE MEDIA GROUP. UNIVERSAL_READY.</span>
            <div class="flex items-center gap-4 px-6 py-2.5 rounded-full bg-slate-50 border border-slate-100">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse shadow-glow"></div>
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-[1em]">PLATFORM_STABLE</span>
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
