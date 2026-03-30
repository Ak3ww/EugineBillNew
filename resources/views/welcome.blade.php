<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eugine Media Group - IT and Network Solution</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Geist', sans-serif !important; }
        .font-headings { font-family: 'Outfit', sans-serif !important; }
        
        .clean-glass {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .clean-glass:hover {
            border: 1px solid rgba(99, 102, 241, 0.2);
            background: rgba(15, 23, 42, 0.6);
        }

        .hero-glow {
            background: radial-gradient(circle at center, rgba(99, 102, 241, 0.08) 0%, transparent 70%);
        }

        .cta-glow {
            box-shadow: 0 0 30px rgba(99, 102, 241, 0.2);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-300 selection:bg-brand-indigo selection:text-white overflow-x-hidden">
    
    <!-- Superior Integrated Header -->
    <header class="relative min-h-screen flex flex-col hero-glow">
        <nav class="absolute top-0 w-full z-50">
            <div class="max-w-7xl mx-auto px-8 h-24 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-brand-indigo flex items-center justify-center shadow-lg shadow-brand-indigo/20">
                        <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-headings font-black text-white tracking-tighter uppercase leading-none">Eugine Media Group</span>
                        <span class="text-[9px] font-black text-brand-indigo uppercase tracking-[0.4em] mt-1">IT and Network Solution</span>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-10">
                    <a href="#layanan" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-brand-indigo transition-colors">Layanan</a>
                    <a href="#fitur" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-brand-indigo transition-colors">Infrastruktur</a>
                    <a href="#kontak" class="text-[10px] font-black uppercase tracking-[0.2em] hover:text-brand-indigo transition-colors">Kontak</a>
                    <div class="h-4 w-px bg-white/10"></div>
                    <a href="{{ route('customer.login') }}" class="flex items-center gap-3 px-7 py-3 rounded-2xl bg-white text-slate-950 hover:bg-brand-indigo hover:text-white transition-all duration-300 shadow-sm">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Portal Pelanggan</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Centered Hero Body -->
        <div class="flex-1 flex items-center justify-center relative px-6 py-32 text-center">
            <div class="max-w-5xl space-y-12">
                <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white/5 border border-white/10 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-indigo"></span>
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">Solusi Jaringan Masa Depan</span>
                </div>
                
                <h1 class="text-6xl md:text-9xl font-headings font-black text-white leading-[0.85] tracking-tighter italic lg:px-20">
                    <span class="block opacity-90">KONEKTIVITAS</span>
                    <span class="block text-brand-indigo italic">TANPA BATAS</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto leading-relaxed font-medium">
                    Eugine Media Group menyediakan infrastruktur fiber optik berkecepatan tinggi dengan keandalan mission-critical untuk bisnis dan hunian Anda.
                </p>
                
                <div class="flex flex-wrap gap-6 justify-center pt-8">
                    <a href="#paket" class="px-12 py-6 rounded-2xl bg-brand-indigo text-white font-headings font-black uppercase tracking-widest text-[11px] hover:translate-y-[-4px] transition-all duration-300 cta-glow">
                        Lihat Paket Internet
                    </a>
                    <a href="{{ route('order.track') }}" class="px-12 py-6 rounded-2xl bg-slate-900 border border-white/10 text-white font-headings font-black uppercase tracking-widest text-[11px] hover:bg-slate-800 transition-all duration-300">
                        Lacak Pesanan
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Anchor -->
        <div class="absolute bottom-12 left-1/2 -translate-x-1/2 opacity-20 hover:opacity-100 transition-opacity">
            <div class="w-px h-16 bg-gradient-to-b from-brand-indigo to-transparent"></div>
        </div>
    </header>

    <!-- Professional Features -->
    <section id="fitur" class="py-40 bg-slate-950">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="space-y-6 group">
                    <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center group-hover:border-brand-indigo transition-all duration-500">
                        <i data-lucide="zap" class="w-7 h-7 text-brand-indigo"></i>
                    </div>
                    <h3 class="text-xl font-headings font-black text-white uppercase italic tracking-tighter">Kecepatan Hyper-Scale</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Backbone fiber optik dengan latensi ultra-rendah untuk kebutuhan streaming dan operasional real-time.</p>
                </div>

                <div class="space-y-6 group">
                    <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center group-hover:border-brand-indigo transition-all duration-500">
                        <i data-lucide="activity" class="w-7 h-7 text-brand-indigo"></i>
                    </div>
                    <h3 class="text-xl font-headings font-black text-white uppercase italic tracking-tighter">Keandalan Tinggi</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Topologi jaringan redundant dengan pemantauan proaktif 24/7 untuk menjamin uptime maksimal.</p>
                </div>

                <div class="space-y-6 group">
                    <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center group-hover:border-brand-indigo transition-all duration-500">
                        <i data-lucide="shield" class="w-7 h-7 text-brand-indigo"></i>
                    </div>
                    <h3 class="text-xl font-headings font-black text-white uppercase italic tracking-tighter">Gerbang Aman</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Perlindungan firewall tingkat lanjut untuk menjaga aset digital dan privasi koneksi Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Clean Pricing Matrix -->
    <section id="paket" class="py-40 relative">
        <div class="max-w-7xl mx-auto px-8">
            <div class="text-center mb-24 space-y-4">
                <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.5em]">Katalog Layanan</span>
                <h2 class="text-4xl md:text-6xl font-headings font-black text-white tracking-tighter italic uppercase underline decoration-brand-indigo/30 underline-offset-[12px]">PILIH KECEPATAN ANDA</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @forelse($packages ?? [] as $index => $package)
                @php $isPopular = $index === 1; @endphp
                <div class="clean-glass rounded-[2rem] p-10 group transition-all duration-500 {{ $isPopular ? 'border-brand-indigo/30 bg-indigo-500/5' : '' }}">
                    <div class="flex justify-between items-start mb-12">
                        <div>
                            <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter leading-none mb-3">{{ $package->name }}</h3>
                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ $package->description ?? 'Solusi Jaringan Terpercaya' }}</span>
                        </div>
                        @if($isPopular)
                        <span class="px-4 py-1.5 rounded-full bg-brand-indigo text-[9px] font-black text-white uppercase tracking-widest">TERBAIK</span>
                        @endif
                    </div>

                    <div class="mb-12 flex items-baseline gap-2">
                        <span class="text-5xl font-headings font-black text-white tracking-tighter">Rp {{ number_format($package->price / 1000, 0) }}K</span>
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">/ Bulan</span>
                    </div>

                    <ul class="space-y-6 mb-12">
                        <li class="flex items-center gap-4">
                            <i data-lucide="check" class="w-4 h-4 text-brand-indigo"></i>
                            <span class="text-xs font-bold text-slate-400 group-hover:text-white transition-colors">Kecepatan {{ $package->speed }}</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i data-lucide="check" class="w-4 h-4 text-brand-indigo"></i>
                            <span class="text-xs font-bold text-slate-400 group-hover:text-white transition-colors">Kuota Tanpa Batas</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i data-lucide="check" class="w-4 h-4 text-brand-indigo"></i>
                            <span class="text-xs font-bold text-slate-400 group-hover:text-white transition-colors">Instalasi Profesional</span>
                        </li>
                    </ul>

                    <a href="{{ route('order.create', $package) }}" class="block w-full py-5 rounded-2xl text-center font-headings font-black uppercase tracking-widest text-[10px] transition-all duration-500 {{ $isPopular ? 'bg-brand-indigo text-white' : 'bg-white/5 border border-white/10 text-white hover:bg-brand-indigo hover:border-brand-indigo hover:text-white' }}">
                        Daftar Sekarang
                    </a>
                </div>
                @empty
                <div class="col-span-3 text-center py-24 clean-glass rounded-[2rem]">
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest">Belum ada paket tersedia saat ini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Direct Contact -->
    <section id="kontak" class="py-40 bg-slate-950 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-8 text-center">
            <h2 class="text-4xl font-headings font-black text-white tracking-tighter uppercase italic mb-8">HUBUNGI <span class="text-brand-indigo">KAMI</span></h2>
            <p class="text-slate-400 max-w-xl mx-auto mb-16 font-medium">Tim dukungan teknis kami siap melayani Anda 24/7 untuk solusi jaringan terbaik.</p>
            
            <div class="flex flex-wrap gap-8 justify-center">
                <a href="https://wa.me/{{ companyPhone() }}" class="flex items-center gap-4 px-10 py-5 rounded-2xl clean-glass text-white hover:border-brand-indigo transition-all">
                    <i data-lucide="message-circle" class="w-6 h-6 text-brand-indigo"></i>
                    <span class="text-xs font-black uppercase tracking-widest">WhatsApp Business</span>
                </a>
                <a href="mailto:{{ companyEmail() }}" class="flex items-center gap-4 px-10 py-5 rounded-2xl clean-glass text-white hover:border-brand-indigo transition-all">
                    <i data-lucide="mail" class="w-6 h-6 text-brand-indigo"></i>
                    <span class="text-xs font-black uppercase tracking-widest">Email Resmi</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Professional Minimalism Footer -->
    <footer class="bg-slate-950 py-24 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-8 flex flex-col md:flex-row justify-between items-center gap-12">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo/10 border border-brand-indigo/20 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5 text-brand-indigo"></i>
                </div>
                <span class="text-xl font-headings font-black text-white uppercase italic tracking-tighter">Eugine Media Group</span>
            </div>

            <div class="flex gap-12 text-[10px] font-black uppercase tracking-widest text-slate-500">
                <a href="{{ route('admin.login') }}" class="hover:text-white transition-colors">Akses Admin</a>
                <a href="{{ route('customer.login') }}" class="hover:text-white transition-colors">E-Klien</a>
                <a href="{{ route('agent.login') }}" class="hover:text-white transition-colors">Mitra</a>
            </div>

            <div class="text-right">
                <span class="text-[9px] font-black text-slate-600 uppercase tracking-widest">&copy; {{ date('Y') }} Eugine Media Group. All Systems Operational.</span>
            </div>
        </div>
    </footer>

    <!-- Lucide Initialization -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
