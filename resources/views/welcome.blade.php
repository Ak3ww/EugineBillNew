<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ companyName() }} - IT and Network Solution</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Geist', sans-serif !important; }
        .font-headings { font-family: 'Outfit', sans-serif !important; }
        
        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(99, 102, 241, 0.1);
        }
        
        .glass-card:hover {
            border: 1px solid rgba(99, 102, 241, 0.3);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);
        }

        .text-glow {
            text-shadow: 0 0 20px rgba(79, 70, 229, 0.4);
        }

        .bg-grid {
            background-image: radial-gradient(rgba(99, 102, 241, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .indigo-orb {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(60px);
            z-index: 0;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-300 selection:bg-brand-indigo selection:text-white overflow-x-hidden bg-grid">
    
    <!-- Premium Navigation -->
    <nav class="fixed top-0 w-full z-[100] transition-all duration-500 border-b border-white/5 bg-slate-950/80 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="w-10 h-10 rounded-xl bg-brand-indigo flex items-center justify-center shadow-lg shadow-brand-indigo/20 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <span class="block text-lg font-headings font-black text-white tracking-tighter uppercase leading-none">{{ companyName() }}</span>
                    <span class="text-[8px] font-black text-brand-indigo/80 uppercase tracking-[0.3em] block mt-1">IT and Network Solution</span>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-10">
                <a href="#packages" class="text-xs font-black uppercase tracking-widest hover:text-brand-indigo transition-colors">Solutions</a>
                <a href="#features" class="text-xs font-black uppercase tracking-widest hover:text-brand-indigo transition-colors">Infrastructure</a>
                <a href="#contact" class="text-xs font-black uppercase tracking-widest hover:text-brand-indigo transition-colors">Contact</a>
                
                <div class="h-4 w-px bg-white/10 mx-2"></div>
                
                <a href="{{ route('customer.login') }}" class="flex items-center gap-2.5 px-6 py-2.5 rounded-full bg-white/5 border border-white/10 hover:bg-brand-indigo hover:border-brand-indigo text-white transition-all duration-300 group shadow-sm">
                    <i data-lucide="user" class="w-4 h-4 text-brand-indigo group-hover:text-white"></i>
                    <span class="text-xs font-black uppercase tracking-widest">{{ __('messages.login') }}</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Master Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        <div class="indigo-orb -top-20 -left-20 animate-pulse"></div>
        <div class="indigo-orb bottom-0 -right-20 animate-pulse" style="animation-delay: 2s"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-indigo/10 border border-brand-indigo/20">
                    <span class="w-2 h-2 rounded-full bg-brand-indigo animate-ping"></span>
                    <span class="text-[10px] font-black text-brand-indigo uppercase tracking-widest">Next-Gen Connectivity</span>
                </div>
                
                <h1 class="text-6xl md:text-8xl font-headings font-black text-white leading-[0.9] tracking-tighter italic">
                    <span class="block">EUGINE</span>
                    <span class="block text-brand-indigo text-glow">MEDIA GROUP</span>
                </h1>
                
                <p class="text-lg text-slate-400 max-w-lg leading-relaxed font-medium">
                    {{ __('IT and Network Solution') }}. Empowering businesses and homes with hyper-fast fiber infrastructure and mission-critical network reliability.
                </p>
                
                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="#packages" class="px-10 py-5 rounded-2xl bg-brand-indigo text-white font-headings font-black uppercase tracking-widest text-xs shadow-xl shadow-brand-indigo/30 hover:shadow-brand-indigo/50 hover:-translate-y-1 transition-all duration-300">
                        Explore Solutions
                    </a>
                    <a href="{{ route('order.track') }}" class="px-10 py-5 rounded-2xl bg-white/5 border border-white/10 text-white font-headings font-black uppercase tracking-widest text-xs hover:bg-white/10 transition-all duration-300">
                        Track Service
                    </a>
                </div>
            </div>

            <div class="relative hidden md:block">
                <div class="relative z-20 glass-card rounded-[2.5rem] p-1.5 border-brand-indigo/30">
                    <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=1000" class="rounded-[2.2rem] shadow-2xl opacity-90" alt="Infrastructure">
                </div>
                <div class="absolute -top-10 -right-10 w-40 h-40 glass-card rounded-3xl flex items-center justify-center flex-col gap-2 z-30 animate-bounce" style="animation-duration: 4s">
                    <span class="text-3xl font-headings font-black text-white">1.2G</span>
                    <span class="text-[9px] font-black text-brand-indigo uppercase tracking-widest">Speed Latency</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Unified Feature Infrastructure -->
    <section id="features" class="py-32 relative bg-slate-950/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-24">
                <h2 class="text-4xl font-headings font-black text-white tracking-tight italic uppercase mb-4 tracking-tighter">Mission-Critical <span class="text-brand-indigo">Infrastructure</span></h2>
                <div class="w-20 h-1 bg-brand-indigo mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 01 -->
                <div class="glass-card p-10 rounded-[2rem] group hover:-translate-y-2 transition-all duration-500">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/10 border border-brand-indigo/20 flex items-center justify-center mb-8 group-hover:bg-brand-indigo group-hover:rotate-6 transition-all duration-500">
                        <i data-lucide="zap" class="w-8 h-8 text-brand-indigo group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xl font-headings font-black text-white uppercase italic tracking-tighter mb-4">Hyper-Scale Speed</h3>
                    <p class="text-sm text-slate-400 leading-relaxed font-medium">Ultra-low latency fiber backbone designed for the most demanding streaming and real-time operations.</p>
                </div>

                <!-- Feature 02 -->
                <div class="glass-card p-10 rounded-[2rem] group hover:-translate-y-2 transition-all duration-500 border-brand-indigo/30 shadow-lg shadow-brand-indigo/5">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo flex items-center justify-center mb-8 group-hover:rotate-6 transition-all duration-500 shadow-lg shadow-brand-indigo/20">
                        <i data-lucide="activity" class="w-8 h-8 text-white"></i>
                    </div>
                    <h3 class="text-xl font-headings font-black text-white uppercase italic tracking-tighter mb-4">Unmatched Reliability</h3>
                    <p class="text-sm text-slate-400 leading-relaxed font-medium">99.9% redundant network topology with automated failover and 24/7 proactive NOC monitoring.</p>
                </div>

                <!-- Feature 03 -->
                <div class="glass-card p-10 rounded-[2rem] group hover:-translate-y-2 transition-all duration-500">
                    <div class="w-16 h-16 rounded-2xl bg-brand-indigo/10 border border-brand-indigo/20 flex items-center justify-center mb-8 group-hover:bg-brand-indigo group-hover:rotate-6 transition-all duration-500">
                        <i data-lucide="lock" class="w-8 h-8 text-brand-indigo group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xl font-headings font-black text-white uppercase italic tracking-tighter mb-4">Secure Gateway</h3>
                    <p class="text-sm text-slate-400 leading-relaxed font-medium">Enterprise-grade firewall protection and encrypted traffic lanes to safeguard your digital assets.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Matrix -->
    <section id="packages" class="py-32 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-24 gap-8">
                <div>
                    <span class="text-[10px] font-black text-brand-indigo uppercase tracking-[0.5em] block mb-4">Performance Tiers</span>
                    <h2 class="text-4xl md:text-5xl font-headings font-black text-white tracking-tighter italic uppercase leading-none">Choose Your <span class="text-brand-indigo">Velocity</span></h2>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-400 max-w-xs font-medium">Select the precision package tailored for your connectivity requirements.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($packages ?? [] as $index => $package)
                @php $isPopular = $index === 1; @endphp
                <div class="glass-card rounded-[2.5rem] p-1 w-full group transition-all duration-500 {{ $isPopular ? 'border-brand-indigo/50 shadow-2xl shadow-brand-indigo/5 -translate-y-4' : '' }}">
                    <div class="p-10 rounded-[2.3rem] {{ $isPopular ? 'bg-indigo-500/5' : '' }}">
                        <div class="flex justify-between items-start mb-10">
                            <div>
                                <h3 class="text-2xl font-headings font-black text-white uppercase italic tracking-tighter leading-none mb-2">{{ $package->name }}</h3>
                                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">{{ $package->description ?? 'Reliable Network Solution' }}</span>
                            </div>
                            @if($isPopular)
                            <span class="px-3 py-1 rounded-full bg-brand-indigo text-[8px] font-black text-white uppercase tracking-widest animate-pulse">ELITE TIER</span>
                            @endif
                        </div>

                        <div class="mb-10 flex items-baseline gap-1">
                            <span class="text-5xl font-headings font-black text-white leading-none tracking-tighter">Rp {{ number_format($package->price / 1000, 0) }}K</span>
                            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">/ Month</span>
                        </div>

                        <ul class="space-y-6 mb-12">
                            <li class="flex items-center gap-4 group/item">
                                <div class="w-6 h-6 rounded-full bg-brand-indigo/10 flex items-center justify-center group-hover/item:bg-brand-indigo transition-colors">
                                    <i data-lucide="check" class="w-3 h-3 text-brand-indigo group-hover:text-white"></i>
                                </div>
                                <span class="text-xs font-bold text-slate-400 group-hover/item:text-white transition-colors">Speed up to {{ $package->speed }}</span>
                            </li>
                            <li class="flex items-center gap-4 group/item">
                                <div class="w-6 h-6 rounded-full bg-brand-indigo/10 flex items-center justify-center group-hover/item:bg-brand-indigo transition-colors">
                                    <i data-lucide="check" class="w-3 h-3 text-brand-indigo group-hover:text-white"></i>
                                </div>
                                <span class="text-xs font-bold text-slate-400 group-hover/item:text-white transition-colors">Unlimited Performance Quota</span>
                            </li>
                            <li class="flex items-center gap-4 group/item">
                                <div class="w-6 h-6 rounded-full bg-brand-indigo/10 flex items-center justify-center group-hover/item:bg-brand-indigo transition-colors">
                                    <i data-lucide="check" class="w-3 h-3 text-brand-indigo group-hover:text-white"></i>
                                </div>
                                <span class="text-xs font-bold text-slate-400 group-hover/item:text-white transition-colors">Precision Installation</span>
                            </li>
                        </ul>

                        <a href="{{ route('order.create', $package) }}" class="block w-full py-4 rounded-2xl text-center font-headings font-black uppercase tracking-widest text-[10px] transition-all duration-300 {{ $isPopular ? 'bg-brand-indigo text-white shadow-xl shadow-brand-indigo/20 hover:scale-105' : 'bg-white/5 border border-white/10 text-white hover:bg-brand-indigo hover:border-brand-indigo hover:scale-105' }}">
                            Initialize Plan
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-20 glass-card rounded-[2.5rem]">
                    <i data-lucide="server-off" class="w-12 h-12 text-slate-700 mx-auto mb-6"></i>
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest">No active matrix identified. Contact NOC.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Global Connection Footer -->
    <footer class="bg-slate-950 border-t border-white/5 py-24 relative overflow-hidden">
        <div class="indigo-orb -bottom-40 right-0 opacity-50"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-16">
                <div class="col-span-1 md:col-span-2 space-y-8">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-brand-indigo flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                        </div>
                        <span class="text-2xl font-headings font-black text-white tracking-tighter uppercase italic leading-none">{{ companyName() }}</span>
                    </div>
                    <p class="text-sm text-slate-500 max-w-sm leading-relaxed font-medium">
                        World-class IT and Network Infrastructure. Redefining the boundaries of digital connectivity for modern enterprises and forward-thinking homes.
                    </p>
                    <div class="flex gap-4">
                        <a href="https://wa.me/{{ companyPhone() }}" class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-brand-indigo hover:border-brand-indigo transition-all duration-300 group">
                            <i data-lucide="message-circle" class="w-5 h-5 text-slate-400 group-hover:text-white"></i>
                        </a>
                        <a href="mailto:{{ companyEmail() }}" class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-brand-indigo hover:border-brand-indigo transition-all duration-300 group">
                            <i data-lucide="mail" class="w-5 h-5 text-slate-400 group-hover:text-white"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-[10px] font-black text-white uppercase tracking-[0.4em] mb-10">Resources</h4>
                    <ul class="space-y-4 text-xs font-bold text-slate-500">
                        <li><a href="#packages" class="hover:text-white transition-colors">Residential Fiber</a></li>
                        <li><a href="#features" class="hover:text-white transition-colors">Enterprise Solution</a></li>
                        <li><a href="{{ route('order.track') }}" class="hover:text-white transition-colors">Status Monitor</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[10px] font-black text-white uppercase tracking-[0.4em] mb-10">Portals</h4>
                    <ul class="space-y-4 text-xs font-bold text-slate-500">
                        <li><a href="{{ route('admin.login') }}" class="hover:text-white transition-colors">NOC Panel</a></li>
                        <li><a href="{{ route('customer.login') }}" class="hover:text-white transition-colors">Customer Vault</a></li>
                        <li><a href="{{ route('agent.login') }}" class="hover:text-white transition-colors">Partner Access</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-24 pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <span class="text-[10px] font-black text-slate-700 uppercase tracking-widest">&copy; {{ date('Y') }} {{ companyName() }}. All systems active.</span>
                <div class="flex items-center gap-2">
                    <span class="text-[8px] font-black text-emerald-500 uppercase tracking-widest">Global Network Status: Operational</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts to initialize Lucide -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Check if lucide is available (it should be via app.js vite resource)
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            } else {
                // Fallback: load from CDN if vite didn't bundle it
                const script = document.createElement('script');
                script.src = 'https://unpkg.com/lucide@latest';
                script.onload = () => lucide.createIcons();
                document.body.appendChild(script);
            }
        });
    </script>
</body>
</html>
