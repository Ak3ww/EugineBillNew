@extends('layouts.app')

@section('title', 'Marketing & Referral Dashboard')

@section('content')
<div class="p-6 sm:ml-64">
    <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700 mt-14">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Sistem Referral {{ companyName() }}</h1>
            <p class="text-sm text-gray-500 mt-1">Dukung pertumbuhan jaringan dengan membagikan link pendaftaran Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" x-data="{
            refCode: '{{ $refCode ?? 'BELUM ADA' }}',
            baseUrl: window.location.origin,
            utmSource: '',
            utmMedium: '',
            utmCampaign: '',
            get link() { 
                let url = this.baseUrl + '/daftar/' + this.refCode;
                let params = new URLSearchParams();
                if (this.utmSource) params.append('utm_source', this.utmSource);
                if (this.utmMedium) params.append('utm_medium', this.utmMedium);
                if (this.utmCampaign) params.append('utm_campaign', this.utmCampaign);
                let query = params.toString();
                return query ? url + '?' + query : url;
            },
            copy() {
                if (typeof copyToClipboard === 'function') {
                    copyToClipboard(this.link);
                } else {
                    navigator.clipboard.writeText(this.link);
                }
                showToast('success', 'Link UTM berhasil disalin!');
            }
        }">
            
            <!-- Link Generator Card -->
            <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
                <div class="bg-gradient-to-r from-cyan-600 to-blue-700 p-6 text-white">
                    <h2 class="text-xl font-bold flex items-center gap-2">
                        <i class="fas fa-bullhorn"></i>
                        Marketing & UTM Generator
                    </h2>
                    <p class="text-xs opacity-90 mt-1 italic">Sesuaikan parameter UTM untuk melacak arus pendaftaraan lebih akurat.</p>
                </div>
                
                <div class="p-8 space-y-8">
                    <!-- UTM Inputs -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">UTM Source</label>
                            <input type="text" x-model="utmSource" placeholder="e.g. facebook, wa" class="w-full bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-cyan-500 transition-all text-gray-700 dark:text-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">UTM Medium</label>
                            <input type="text" x-model="utmMedium" placeholder="e.g. cpc, status" class="w-full bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-cyan-500 transition-all text-gray-700 dark:text-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">UTM Campaign</label>
                            <input type="text" x-model="utmCampaign" placeholder="e.g. promo_lebaran" class="w-full bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-cyan-500 transition-all text-gray-700 dark:text-gray-300">
                        </div>
                    </div>

                    <div class="p-5 bg-gray-50 dark:bg-gray-900/50 rounded-2xl border-2 border-dashed border-cyan-100 dark:border-cyan-900/40">
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-cyan-600 dark:text-cyan-400 mb-3">Link Pendaftaran (Real-time)</label>
                        <div class="flex flex-col sm:flex-row items-center gap-3">
                            <div class="flex-1 w-full bg-white dark:bg-gray-800 border-2 border-gray-100 dark:border-gray-700 rounded-xl p-3 flex items-center gap-3 overflow-hidden">
                                <i class="fas fa-link text-cyan-500"></i>
                                <span class="text-sm font-bold truncate select-all text-gray-700 dark:text-gray-300" x-text="link"></span>
                            </div>
                            <button @click="copy()" class="w-full sm:w-auto bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-cyan-600/20 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-copy"></i>
                                Salin Link
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4">Simulasi Tampilan Media Sosial</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <button @click="selectedPlatform = 'whatsapp'" :class="selectedPlatform == 'whatsapp' ? 'bg-green-50 border-green-200 shadow-sm' : 'hover:bg-gray-50 border-transparent'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                                <i class="fab fa-whatsapp text-3xl text-green-500 mb-2"></i>
                                <span class="text-[10px] font-bold uppercase">WhatsApp</span>
                            </button>
                            <button @click="selectedPlatform = 'facebook'" :class="selectedPlatform == 'facebook' ? 'bg-blue-50 border-blue-200 shadow-sm' : 'hover:bg-gray-50 border-transparent'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                                <i class="fab fa-facebook text-3xl text-blue-600 mb-2"></i>
                                <span class="text-[10px] font-bold uppercase">Facebook</span>
                            </button>
                            <button @click="selectedPlatform = 'instagram'" :class="selectedPlatform == 'instagram' ? 'bg-pink-50 border-pink-200 shadow-sm' : 'hover:bg-gray-50 border-transparent'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                                <i class="fab fa-instagram text-3xl text-pink-600 mb-2"></i>
                                <span class="text-[10px] font-bold uppercase">Instagram</span>
                            </button>
                            <button @click="selectedPlatform = 'google'" :class="selectedPlatform == 'google' ? 'bg-red-50 border-red-200 shadow-sm' : 'hover:bg-gray-50 border-transparent'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                                <i class="fab fa-google text-3xl text-red-500 mb-2"></i>
                                <span class="text-[10px] font-bold uppercase">Google</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Card -->
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 text-center">
                    <h3 class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-2">Referral Code Anda</h3>
                    <div class="text-4xl font-extrabold text-cyan-600 dark:text-cyan-400 font-mono tracking-tighter" x-text="refCode"></div>
                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800">
                            <div class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $totalLeads }}</div>
                            <div class="text-[9px] font-bold uppercase text-gray-400">Pendaftar</div>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800">
                            <div class="text-2xl font-bold text-gray-800 dark:text-gray-200">{{ $totalClosing }}</div>
                            <div class="text-[9px] font-bold uppercase text-gray-400">Closing</div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-900 p-6 rounded-3xl shadow-2xl relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 h-24 w-24 bg-cyan-500/10 rounded-full blur-2xl group-hover:bg-cyan-500/20 transition-all"></div>
                    <form action="{{ route('admin.marketing.dashboard') }}" method="GET" class="relative z-10">
                        <h4 class="text-white text-sm font-bold flex items-center gap-2 mb-3">
                            <i class="fas fa-lightbulb text-yellow-400"></i>
                            Pro Tip
                        </h4>
                        <p class="text-gray-400 text-[11px] leading-relaxed">
                            Pastikan link Anda terpasang di bio Instagram atau status WhatsApp. Setiap pendaftar otomatis tercatat di bawah akun Anda.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <!-- Leads Table -->
        <div class="mt-10 bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="px-8 py-6 border-b dark:border-gray-700 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Pendaftar Melalui Link Anda</h3>
                    <p class="text-xs text-gray-500">Menampilkan 10 data pendaftaran terakhir.</p>
                </div>
                <i class="fas fa-history text-gray-300 text-xl"></i>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-[10px] text-gray-400 uppercase bg-gray-50 dark:bg-gray-900/50">
                        <tr>
                            <th class="px-8 py-4">Tanggal</th>
                            <th class="px-8 py-4">Nama Pelanggan</th>
                            <th class="px-8 py-4">Paket</th>
                            <th class="px-8 py-4">Sumber Platform</th>
                            <th class="px-8 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-gray-700">
                        @forelse($leads as $lead)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/30 transition-colors">
                            <td class="px-8 py-5 text-gray-500">{{ $lead->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-8 py-5 font-bold text-gray-800 dark:text-gray-200">{{ $lead->customer_name }}</td>
                            <td class="px-8 py-5">
                                <span class="px-3 py-1 bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-400 rounded-full text-[10px] font-bold">
                                    {{ $lead->package->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-2">
                                    @if($lead->detected_source == 'Facebook') <i class="fab fa-facebook text-blue-600"></i>
                                    @elseif($lead->detected_source == 'Instagram') <i class="fab fa-instagram text-pink-600"></i>
                                    @elseif($lead->detected_source == 'WhatsApp/Direct') <i class="fab fa-whatsapp text-green-500"></i>
                                    @else <i class="fas fa-globe text-gray-400"></i>
                                    @endif
                                    <span class="text-xs font-medium">{{ $lead->detected_source }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 rounded-full text-[10px] font-bold uppercase">
                                    {{ $lead->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center text-gray-400 italic">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-users-slash text-4xl opacity-20"></i>
                                    <span>Belum ada data pendaftaran melalui link Anda.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
