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
        
        .nano-glass {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .nano-glass:hover {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(99, 102, 241, 0.3);
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(99, 102, 241, 0.1);
        }

        .hero-title-nano {
            font-size: clamp(3.5rem, 12vw, 9rem);
            line-height: 0.8;
            letter-spacing: -0.06em;
            font-weight: 900;
        }

        .nano-bg-visual {
            background-image: linear-gradient(to bottom, rgba(15, 23, 42, 0.4), rgba(15, 23, 42, 0.98)), url('{{ asset('assets/images/hero/nano_v4.png') }}');
            background-size: cover;
            background-position: center;
        }

        .pricing-card-equal {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .pricing-card-equal > .content {
            flex-grow: 1;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-300 selection:bg-brand-indigo selection:text-white overflow-x-hidden">
    
    <!-- Nano Sticky Header -->
    <nav class="fixed top-0 w-full z-[2000] border-b border-white/[0.05] bg-slate-950/85 backdrop-blur-3xl px-12 h-20 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-brand-indigo flex items-center justify-center shadow-xl shadow-brand-indigo/10 border border-white/10">
                <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xl font-headings font-black text-white tracking-tighter uppercase leading-none">Eugine Media Group</span>
                <span class="text-[9px] font-black text-brand-indigo uppercase tracking-[0.4em] mt-1.5">{{ $homepage['homepage_tagline'] ?? 'IT and Network Solution' }}</span>
            </div>
        </div>

        <div class="hidden lg:flex items-center gap-12">
            <a href="#layanan" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-white transition-all">Teknologi</a>
            <a href="#paket" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-white transition-all">Akses</a>
            <a href="#testimoni" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-white transition-all">Relasi</a>
            <div class="h-5 w-px bg-white/15"></div>
            <a href="{{ route('customer.login') }}" class="px-8 py-3.5 rounded-2xl bg-white text-slate-950 hover:bg-brand-indigo hover:text-white transition-all font-headings font-black uppercase text-[10px] tracking-widest shadow-2xl">
                 Portal Akses
            </a>
        </div>
    </nav>

    <!-- Nano Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 nano-bg-visual overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-12 text-center space-y-14">
            <div data-aos="fade-down" class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-white/[0.03] border border-white/[0.08] backdrop-blur-xl">
                <div class="w-2 h-2 rounded-full bg-brand-indigo animate-ping"></div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em]">Precision Infrastructure Protocol</span>
            </div>
            
            <h1 data-aos="zoom-out-up" data-aos-duration="1500" class="hero-title-nano font-headings italic text-white">
                <span class="block opacity-90 leading-[0.8] mb-4">{{ $homepage['homepage_hero_h1'] ?? 'KONEKTIVITAS' }}</span>
                <span class="block text-brand-indigo leading-[0.8]">TANPA BATAS</span>
            </h1>
            
            <p data-aos="fade-up" data-aos-delay="400" class="text-xl md:text-2xl text-slate-400 max-w-3xl mx-auto leading-relaxed font-medium">
                {{ $homepage['homepage_hero_desc'] ?? 'Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical.' }}
            </p>
            
            <div data-aos="fade-up" data-aos-delay="600" class="flex flex-wrap gap-8 justify-center pt-10">
                <a href="#paket" class="px-14 py-7 rounded-2xl bg-brand-indigo text-white font-headings font-black uppercase tracking-widest text-[11px] shadow-2xl shadow-brand-indigo/30 hover:shadow-brand-indigo/60 transition-all hover:scale-105">
                    {{ $homepage['homepage_cta_primary'] ?? 'Lihat Paket Internet' }}
                </a>
                <a href="{{ route('order.track') }}" class="px-14 py-7 rounded-2xl bg-white/[0.05] border border-white/10 text-white font-headings font-black uppercase tracking-widest text-[11px] hover:bg-white/15 transition-all">
                    {{ $homepage['homepage_cta_secondary'] ?? 'Lacak Pesanan' }}
                </a>
            </div>
        </div>

        <!-- Geometric Perfection Indicator -->
        <div class="absolute bottom-16 left-1/2 -translate-x-1/2 flex flex-col items-center gap-4 opacity-40">
            <div class="w-[1px] h-20 bg-gradient-to-b from-brand-indigo to-transparent"></div>
        </div>
    </section>

    <!-- Professional Nano Grid -->
    <section id="layanan" class="py-48 bg-slate-950 relative">
        <div class="absolute inset-0 bg-grid-white/[0.01] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-12 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                <div data-aos="fade-up" data-aos-delay="100" class="p-10 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.05] space-y-8 h-full">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/[0.03] border border-brand-indigo/10 flex items-center justify-center">
                        <i data-lucide="zap" class="w-8 h-8 text-brand-indigo"></i>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter">Hyper-Scale Speed</h3>
                        <p class="text-sm text-slate-500 leading-relaxed font-medium">Latensi ultra-rendah untuk kebutuhan streaming dan operasional real-time skala besar.</p>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="p-10 rounded-[2.5rem] bg-white/[0.02] border border-brand-indigo/10 space-y-8 h-full shadow-2xl shadow-brand-indigo/5">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-lg shadow-brand-indigo/20">
                        <i data-lucide="activity" class="w-8 h-8 text-white"></i>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter">Unmatched Uptime</h3>
                        <p class="text-sm text-slate-500 leading-relaxed font-medium">Jaringan redundant dengan pemantauan proaktif 24/7 untuk menjamin stabilitas tanpa batas.</p>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="p-10 rounded-[2.5rem] bg-white/[0.02] border border-white/[0.05] space-y-8 h-full">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/[0.03] border border-brand-indigo/10 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-8 h-8 text-brand-indigo"></i>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter">Elite Security</h3>
                        <p class="text-sm text-slate-500 leading-relaxed font-medium">Perlindungan berlapis untuk menjaga aset digital Anda tetap aman di tengah ancaman siber.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Geometric Pricing Matrix (Absolute Alignment) -->
    <section id="paket" class="py-48 relative border-t border-white/[0.03]">
        <div class="max-w-7xl mx-auto px-12">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-32 gap-12" data-aos="fade-right">
                <div class="space-y-6">
                    <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.8em] block">Velocity Protocols</span>
                    <h2 class="hero-title-nano text-white !text-6xl md:!text-8xl italic uppercase">MATRIX LAYANAN</h2>
                </div>
                <p class="text-slate-500 max-w-sm font-bold uppercase text-[11px] tracking-[0.2em] leading-relaxed">Arsitektur paket internet presisi yang dirancang untuk performa konektivitas tanpa kompromi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-stretch">
                @forelse($packages ?? [] as $index => $package)
                @php $isPopular = $index === 1; @endphp
                <div data-aos="fade-up" data-aos-delay="{{ $index * 150 }}" class="nano-glass rounded-[3rem] p-12 pricing-card-equal {{ $isPopular ? 'border-brand-indigo/40 bg-brand-indigo/[0.03]' : '' }}">
                    <div class="flex-grow space-y-12">
                        <div class="flex justify-between items-start">
                            <div class="space-y-3">
                                <h3 class="text-3xl font-headings font-black text-white uppercase italic tracking-tighter leading-none">{{ $package->name }}</h3>
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest tracking-[0.3em] block">{{ $package->description ?? 'Elite Connectivity' }}</span>
                            </div>
                            @if($isPopular)
                            <div class="w-8 h-8 rounded-full bg-brand-indigo flex items-center justify-center shadow-glow-indigo">
                                <i data-lucide="zap" class="w-4 h-4 text-white"></i>
                            </div>
                            @endif
                        </div>

                        <div class="flex items-baseline gap-2">
                            <span class="text-7xl font-headings font-black text-white tracking-tighter italic">Rp {{ number_format($package->price / 1000, 0) }}K</span>
                            <span class="text-[12px] font-black text-slate-600 uppercase tracking-widest">/ BLN</span>
                        </div>

                        <ul class="space-y-7">
                            <li class="flex items-center gap-5 group/item">
                                <div class="w-2 h-2 rounded-full bg-brand-indigo group-hover/item:scale-150 transition-transform"></div>
                                <span class="text-[13px] font-black text-slate-400 uppercase tracking-wide">MAX SPEED {{ $package->speed }}</span>
                            </li>
                            <li class="flex items-center gap-5 group/item">
                                <div class="w-2 h-2 rounded-full bg-slate-800 group-hover/item:bg-brand-indigo transition-all"></div>
                                <span class="text-[13px] font-black text-slate-400 uppercase tracking-wide">UNLIMITED CAPACITY</span>
                            </li>
                            <li class="flex items-center gap-5 group/item">
                                <div class="w-2 h-2 rounded-full bg-slate-800 group-hover/item:bg-brand-indigo transition-all"></div>
                                <span class="text-[13px] font-black text-slate-400 uppercase tracking-wide">PRORATA BILLING ACTIVE</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-14">
                        <a href="{{ route('order.create', $package) }}" class="block w-full py-7 rounded-3xl text-center font-headings font-black uppercase tracking-[0.3em] text-[10px] transition-all duration-500 {{ $isPopular ? 'bg-brand-indigo text-white shadow-2xl shadow-brand-indigo/30' : 'bg-white/[0.03] border border-white/[0.08] text-white hover:bg-brand-indigo hover:border-brand-indigo' }}">
                            {{ __('Otorisasi Pesanan') }}
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-32 nano-glass rounded-[3rem]">
                    <p class="text-[11px] font-black text-slate-600 uppercase tracking-[0.8em]">NODE DATABASE TIDAK TERDETEKSI.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Impact Testimonials (Nano-Precision Layout) -->
    <section id="testimoni" class="py-48 bg-slate-950/50 border-y border-white/[0.03]">
        <div class="max-w-7xl mx-auto px-12">
            <div class="text-center mb-32 space-y-6" data-aos="fade-down">
                <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[1em] block mb-4">Trust Infrastructure</span>
                <h2 class="hero-title-nano text-white !text-5xl md:!text-7xl italic uppercase">HUBUNGAN TERPERCAYA</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-stretch">
                <!-- Testimoni 1 -->
                <div data-aos="fade-up" data-aos-delay="100" class="nano-glass p-14 rounded-[3.5rem] flex flex-col justify-between h-full group">
                    <div class="space-y-10">
                        <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-30 group-hover:opacity-100 transition-opacity"></i>
                        <p class="text-xl font-bold text-white italic leading-relaxed tracking-tight">
                            "{{ $homepage['homepage_testimony_text_1'] ?? 'Internet paling stabil yang pernah saya gunakan.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-10 border-t border-white/[0.05]">
                        <div class="w-14 h-14 rounded-2xl bg-brand-indigo/10 flex items-center justify-center font-black text-brand-indigo text-lg shadow-inner">
                            {{ substr($homepage['homepage_testimony_name_1'] ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-black text-white uppercase tracking-widest leading-none mb-2">{{ $homepage['homepage_testimony_name_1'] ?? 'Andi Wijaya' }}</p>
                            <span class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em]">Verified Partner</span>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 2 -->
                <div data-aos="fade-up" data-aos-delay="200" class="nano-glass p-14 rounded-[3.5rem] flex flex-col justify-between h-full bg-brand-indigo/[0.04] border-brand-indigo/20 group">
                    <div class="space-y-10">
                        <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-50 group-hover:opacity-100 transition-opacity"></i>
                        <p class="text-xl font-bold text-white italic leading-relaxed tracking-tight">
                            "{{ $homepage['homepage_testimony_text_2'] ?? 'Sangat membantu operasional bisnis cafe saya.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-10 border-t border-white/[0.05]">
                        <div class="w-14 h-14 rounded-2xl bg-brand-indigo flex items-center justify-center font-black text-white text-lg shadow-glow-indigo">
                            {{ substr($homepage['homepage_testimony_name_2'] ?? 'S', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-black text-white uppercase tracking-widest leading-none mb-2">{{ $homepage['homepage_testimony_name_2'] ?? 'Siska Pratama' }}</p>
                            <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.2em]">Strategic Client</span>
                        </div>
                    </div>
                </div>

                <!-- Testimoni 3 -->
                <div data-aos="fade-up" data-aos-delay="300" class="nano-glass p-14 rounded-[3.5rem] flex flex-col justify-between h-full group">
                    <div class="space-y-10">
                        <i data-lucide="quote" class="w-12 h-12 text-brand-indigo opacity-30 group-hover:opacity-100 transition-opacity"></i>
                        <p class="text-xl font-bold text-white italic leading-relaxed tracking-tight">
                            "{{ $homepage['homepage_testimony_text_3'] ?? 'Koneksi tanpa hambatan untuk gaming dan streaming.' }}"
                        </p>
                    </div>
                    <div class="mt-14 flex items-center gap-6 pt-10 border-t border-white/[0.05]">
                        <div class="w-14 h-14 rounded-2xl bg-brand-indigo/10 flex items-center justify-center font-black text-brand-indigo text-lg shadow-inner">
                            {{ substr($homepage['homepage_testimony_name_3'] ?? 'R', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-black text-white uppercase tracking-widest leading-none mb-2">{{ $homepage['homepage_testimony_name_3'] ?? 'Rizky Ramadhan' }}</p>
                            <span class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em]">Home Enterprise</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Professional Nano Footer -->
    <footer class="bg-slate-950 py-40 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-12 relative z-10 flex flex-col md:flex-row justify-between items-start gap-24">
            <div class="space-y-12 max-w-sm">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-indigo flex items-center justify-center shadow-2xl">
                        <i data-lucide="shield-check" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-3xl font-headings font-black text-white uppercase italic tracking-tighter">Eugine Media Group</span>
                </div>
                <p class="text-sm text-slate-600 font-bold uppercase tracking-[0.1em] leading-loose">
                    Arsitektur konektivitas mutakhir untuk era digital. Redefining the infrastructure of IT and Network solutions.
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-24">
                <div>
                    <h4 class="text-[10px] font-black text-white uppercase tracking-[0.8em] mb-12">Portal</h4>
                    <ul class="space-y-6 text-[11px] font-black text-slate-600 uppercase tracking-[0.3em]">
                        <li><a href="{{ route('admin.login') }}" class="hover:text-brand-indigo transition-colors">NOC Terminal</a></li>
                        <li><a href="{{ route('customer.login') }}" class="hover:text-brand-indigo transition-colors">Vault Client</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[10px] font-black text-white uppercase tracking-[0.8em] mb-12">Comms</h4>
                    <ul class="space-y-6 text-[11px] font-black text-slate-600 uppercase tracking-[0.3em]">
                        <li><a href="https://wa.me/{{ companyPhone() }}" class="hover:text-white">WA Terminal</a></li>
                        <li><a href="mailto:{{ companyEmail() }}" class="hover:text-white">Secure Mail</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-12 mt-40 flex flex-col md:flex-row justify-between items-center pt-16 border-t border-white/[0.03] gap-10">
            <span class="text-[9px] font-black text-slate-700 uppercase tracking-[0.5em]">&copy; {{ date('Y') }} EUGINE MEDIA GROUP. PRECISION PROTOCOL READY.</span>
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-[0.8em]">SYSTEMS OPTIMAL</span>
            </div>
        </div>
    </footer>

    <!-- Lucide & AOS Initialization -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        lucide.createIcons();
        AOS.init({
            duration: 1200,
            once: true,
            easing: 'ease-out-quint'
        });
    </script>
</body>
</html>
