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
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { font-family: 'Geist', sans-serif !important; }
        .font-headings { font-family: 'Outfit', sans-serif !important; }
        
        .hero-title {
            font-size: clamp(3rem, 10vw, 8rem);
            line-height: 0.85;
            letter-spacing: -0.05em;
        }

        .ultimate-glass {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .neon-accent {
            background: linear-gradient(90deg, #4f46e5, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-elite {
            background: #4f46e5;
            box-shadow: 0 0 30px rgba(79, 70, 229, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-elite:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 50px rgba(79, 70, 229, 0.5);
        }

        .hero-bg-visual {
            background-image: linear-gradient(to bottom, rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.95)), url('{{ asset('assets/images/hero/elite_v3.png') }}');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-300 selection:bg-brand-indigo selection:text-white overflow-x-hidden">
    
    <!-- Ultimate Sticky Header -->
    <nav class="fixed top-0 w-full z-[1000] border-b border-white/5 bg-slate-950/80 backdrop-blur-2xl px-8 h-20 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-brand-indigo flex items-center justify-center shadow-lg shadow-brand-indigo/20">
                <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xl font-headings font-black text-white tracking-tighter uppercase leading-none">Eugine Media Group</span>
                <span class="text-[9px] font-black text-brand-indigo uppercase tracking-[0.4em] mt-1">{{ $homepage['homepage_tagline'] ?? 'IT and Network Solution' }}</span>
            </div>
        </div>

        <div class="hidden lg:flex items-center gap-10">
            <a href="#layanan" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Layanan</a>
            <a href="#paket" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Paket</a>
            <a href="#testimoni" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-brand-indigo transition-all">Apa Kata Mereka</a>
            <div class="h-4 w-px bg-white/10"></div>
            <a href="{{ route('customer.login') }}" class="px-7 py-3 rounded-2xl bg-white text-slate-950 hover:bg-brand-indigo hover:text-white transition-all font-headings font-black uppercase text-[10px] tracking-widest shadow-xl">
                 Portal Pelanggan
            </a>
        </div>
    </nav>

    <!-- Cinematic Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 hero-bg-visual group overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-brand-indigo/[0.03] to-transparent"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-8 text-center space-y-12">
            <div data-aos="fade-down" class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-brand-indigo/10 border border-brand-indigo/20 backdrop-blur-xl">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo animate-pulse"></span>
                <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.4em]">Infrastruktur Jaringan Masa Depan</span>
            </div>
            
            <h1 data-aos="zoom-out" data-aos-delay="200" class="hero-title font-headings font-black text-white italic">
                <span class="block opacity-90">{{ $homepage['homepage_hero_h1'] ?? 'KONEKTIVITAS' }}</span>
                <span class="block text-brand-indigo shadow-glow-indigo">TANPA BATAS</span>
            </h1>
            
            <p data-aos="fade-up" data-aos-delay="400" class="text-xl text-slate-400 max-w-2xl mx-auto leading-relaxed font-medium">
                {{ $homepage['homepage_hero_desc'] ?? 'Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical.' }}
            </p>
            
            <div data-aos="fade-up" data-aos-delay="600" class="flex flex-wrap gap-6 justify-center pt-8">
                <a href="#paket" class="px-12 py-6 rounded-2xl btn-elite text-white font-headings font-black uppercase tracking-widest text-[11px]">
                    {{ $homepage['homepage_cta_primary'] ?? 'Lihat Paket Internet' }}
                </a>
                <a href="{{ route('order.track') }}" class="px-12 py-6 rounded-2xl bg-white/5 border border-white/10 text-white font-headings font-black uppercase tracking-widest text-[11px] hover:bg-white/10 transition-all">
                    {{ $homepage['homepage_cta_secondary'] ?? 'Lacak Pesanan' }}
                </a>
            </div>
        </div>

        <!-- Dynamic Indicator -->
        <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4 opacity-30">
            <span class="text-[8px] font-black text-white uppercase tracking-[0.5em] rotate-90 mb-8 mt-12">Scroll Explore</span>
            <div class="w-px h-12 bg-gradient-to-b from-brand-indigo back-to-transparent"></div>
        </div>
    </section>

    <!-- Professional Grid Section -->
    <section id="layanan" class="py-40 relative bg-slate-950">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                <div data-aos="fade-right" data-aos-delay="100" class="space-y-6">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/[0.05] border border-brand-indigo/10 flex items-center justify-center">
                        <i data-lucide="zap" class="w-8 h-8 text-brand-indigo"></i>
                    </div>
                    <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter">Kecepatan Hyper-Scale</h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Backbone fiber optik dengan latensi ultra-rendah untuk kebutuhan streaming dan operasional real-time skala besar.</p>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="space-y-6">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/[0.05] border border-brand-indigo/10 flex items-center justify-center">
                        <i data-lucide="activity" class="w-8 h-8 text-brand-indigo"></i>
                    </div>
                    <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter">Keandalan Puncak</h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Topologi jaringan redundant dengan pemantauan proaktif 24/7 untuk menjamin uptime maksimal tanpa kompromi.</p>
                </div>

                <div data-aos="fade-left" data-aos-delay="300" class="space-y-6">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/[0.05] border border-brand-indigo/10 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-8 h-8 text-brand-indigo"></i>
                    </div>
                    <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter">Ekosistem Aman</h3>
                    <p class="text-slate-500 leading-relaxed font-medium">Perlindungan berlapis untuk menjaga aset digital Anda tetap aman di tengah ancaman siber yang dinamis.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Neon Pricing Matrix -->
    <section id="paket" class="py-40 relative overflow-hidden">
        <div class="absolute -right-40 top-40 w-96 h-96 bg-brand-indigo/[0.03] blur-[120px] rounded-full"></div>
        <div class="max-w-7xl mx-auto px-8 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-24 gap-12" data-aos="fade-up">
                <div class="space-y-6">
                    <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.6em] block">Velocity Tiers</span>
                    <h2 class="text-5xl md:text-7xl font-headings font-black text-white tracking-tighter italic uppercase underline decoration-brand-indigo/30 underline-offset-[20px]">Pilih Kecepatan Anda</h2>
                </div>
                <p class="text-slate-500 max-w-sm font-bold uppercase text-[10px] tracking-widest leading-loose">Pilih paket presisi yang dirancang khusus untuk performa konektivitas tanpa batas.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                @forelse($packages ?? [] as $index => $package)
                @php $isPopular = $index === 1; @endphp
                <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}" class="ultimate-glass rounded-[2.5rem] p-10 group transition-all duration-500 hover:scale-[1.02] {{ $isPopular ? 'border-brand-indigo/30 bg-indigo-500/5' : '' }}">
                    <div class="flex justify-between items-start mb-12">
                        <div>
                            <h3 class="text-3xl font-headings font-black text-white uppercase italic tracking-tighter leading-none mb-3">{{ $package->name }}</h3>
                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ $package->description ?? 'Premium Solution' }}</span>
                        </div>
                        @if($isPopular)
                        <span class="px-5 py-2 rounded-full bg-brand-indigo text-[10px] font-black text-white uppercase tracking-widest shadow-glow-indigo">TOP TIER</span>
                        @endif
                    </div>

                    <div class="mb-12 flex items-baseline gap-2">
                        <span class="text-6xl font-headings font-black text-white tracking-tighter italic">Rp {{ number_format($package->price / 1000, 0) }}K</span>
                        <span class="text-[12px] font-black text-slate-500 uppercase tracking-widest">/ Bulan</span>
                    </div>

                    <ul class="space-y-6 mb-12">
                        <li class="flex items-start gap-4">
                            <i data-lucide="arrow-right-circle" class="w-5 h-5 text-brand-indigo shrink-0"></i>
                            <span class="text-xs font-black text-slate-400 uppercase tracking-wide">Up to {{ $package->speed }} Performance</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <i data-lucide="arrow-right-circle" class="w-5 h-5 text-brand-indigo shrink-0"></i>
                            <span class="text-xs font-black text-slate-400 uppercase tracking-wide">Prorata Active Sync</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <i data-lucide="arrow-right-circle" class="w-5 h-5 text-brand-indigo shrink-0"></i>
                            <span class="text-xs font-black text-slate-400 uppercase tracking-wide">Professional Grade CPE</span>
                        </li>
                    </ul>

                    <a href="{{ route('order.create', $package) }}" class="block w-full py-6 rounded-2xl text-center font-headings font-black uppercase tracking-widest text-[11px] transition-all duration-500 {{ $isPopular ? 'bg-brand-indigo text-white shadow-xl shadow-brand-indigo/30' : 'bg-white/5 border border-white/10 text-white hover:bg-brand-indigo hover:border-brand-indigo' }}">
                        Inisiasi Pemasangan
                    </a>
                </div>
                @empty
                <div class="col-span-3 text-center py-24 ultimate-glass rounded-[2.5rem]">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Tidak ada paket teridentifikasi dalam node database.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimoni" class="py-40 bg-slate-950 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-24 space-y-6" data-aos="fade-up">
                <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.6em]">Trust Matrix</span>
                <h2 class="text-4xl md:text-6xl font-headings font-black text-white tracking-tighter uppercase italic">APA KATA <span class="text-brand-indigo">MEREKA?</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Testimoni 1 -->
                <div data-aos="fade-up" data-aos-delay="100" class="ultimate-glass p-12 rounded-[3rem] relative space-y-8">
                    <i data-lucide="quote" class="w-10 h-10 text-brand-indigo opacity-20 absolute top-12 left-12"></i>
                    <p class="text-lg font-medium text-slate-300 italic leading-relaxed pt-8 relative z-10">
                        "{{ $homepage['homepage_testimony_text_1'] ?? 'Internet paling stabil yang pernah saya gunakan.' }}"
                    </p>
                    <div class="flex items-center gap-4 border-t border-white/5 pt-8">
                        <div class="w-12 h-12 rounded-full bg-brand-indigo/20 flex items-center justify-center font-black text-brand-indigo uppercase">
                            {{ substr($homepage['homepage_testimony_name_1'] ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-black text-white uppercase tracking-widest">{{ $homepage['homepage_testimony_name_1'] ?? 'Bapak Andi' }}</p>
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Verified Customer</p>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 2 -->
                <div data-aos="fade-up" data-aos-delay="200" class="ultimate-glass p-12 rounded-[3rem] relative space-y-8 lg:scale-105 border-brand-indigo/20">
                    <i data-lucide="quote" class="w-10 h-10 text-brand-indigo opacity-20 absolute top-12 left-12"></i>
                    <p class="text-lg font-medium text-slate-300 italic leading-relaxed pt-8 relative z-10">
                        "{{ $homepage['homepage_testimony_text_2'] ?? 'Sangat membantu bisnis cafe saya.' }}"
                    </p>
                    <div class="flex items-center gap-4 border-t border-white/5 pt-8">
                        <div class="w-12 h-12 rounded-full bg-brand-indigo/20 flex items-center justify-center font-black text-brand-indigo uppercase">
                            {{ substr($homepage['homepage_testimony_name_2'] ?? 'S', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-black text-white uppercase tracking-widest">{{ $homepage['homepage_testimony_name_2'] ?? 'Ibu Siska' }}</p>
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Business Partner</p>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 3 -->
                <div data-aos="fade-up" data-aos-delay="300" class="ultimate-glass p-12 rounded-[3rem] relative space-y-8">
                    <i data-lucide="quote" class="w-10 h-10 text-brand-indigo opacity-20 absolute top-12 left-12"></i>
                    <p class="text-lg font-medium text-slate-300 italic leading-relaxed pt-8 relative z-10">
                        "{{ $homepage['homepage_testimony_text_3'] ?? 'Pemasangannya rapi dan profesional.' }}"
                    </p>
                    <div class="flex items-center gap-4 border-t border-white/5 pt-8">
                        <div class="w-12 h-12 rounded-full bg-brand-indigo/20 flex items-center justify-center font-black text-brand-indigo uppercase">
                            {{ substr($homepage['homepage_testimony_name_3'] ?? 'R', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-black text-white uppercase tracking-widest">{{ $homepage['homepage_testimony_name_3'] ?? 'Mas Rizky' }}</p>
                            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Home User</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ultimate Minimalism Footer -->
    <footer class="bg-slate-950 py-32 border-t border-white/5 relative overflow-hidden">
        <div class="absolute -left-20 bottom-0 w-80 h-80 bg-brand-indigo/5 blur-[100px] rounded-full"></div>
        <div class="max-w-7xl mx-auto px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-20">
                <div class="col-span-1 md:col-span-2 space-y-10">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-brand-indigo flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
                        </div>
                        <span class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter">Eugine Media Group</span>
                    </div>
                    <p class="text-sm text-slate-500 max-w-sm font-medium leading-relaxed">
                        Redefining the boundaries of digital connectivity with mission-critical infrastructure for the modern era.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-[10px] font-black text-white uppercase tracking-[0.5em] mb-12">Akses Cepat</h4>
                    <ul class="space-y-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest">
                        <li><a href="{{ route('admin.login') }}" class="hover:text-brand-indigo transition-colors italic">NOC Hub</a></li>
                        <li><a href="{{ route('customer.login') }}" class="hover:text-brand-indigo transition-colors italic">Vault Pelanggan</a></li>
                        <li><a href="{{ route('agent.login') }}" class="hover:text-brand-indigo transition-colors italic">Partner Access</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[10px] font-black text-white uppercase tracking-[0.5em] mb-12">Kontak Hub</h4>
                    <ul class="space-y-6 text-[11px] font-bold text-slate-500 uppercase tracking-widest">
                        <li><a href="https://wa.me/{{ companyPhone() }}" class="hover:text-white transition-colors italic">WhatsApp Comms</a></li>
                        <li><a href="mailto:{{ companyEmail() }}" class="hover:text-white transition-colors italic">Official Mail</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-32 pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-8 opacity-40">
                <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest">&copy; {{ date('Y') }} Eugine Media Group. Integrated Infrastructure Protocol.</span>
                <span class="text-[9px] font-black text-emerald-500 uppercase tracking-[0.5em]">Global Status: Optimal</span>
            </div>
        </div>
    </footer>

    <!-- Lucide & AOS Initialization -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic'
        });
    </script>
</body>
</html>
