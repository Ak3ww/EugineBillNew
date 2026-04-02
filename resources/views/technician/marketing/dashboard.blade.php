@extends('layouts.technician')

@section('title', 'Marketing & Referral Dashboard')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Program Referral Teknisi</h1>
            <p class="text-sm text-gray-500">Dapatkan pendaftar baru melalui link personalisasi Anda.</p>
        </div>
        <div class="px-4 py-2 bg-eugine-azure/10 text-eugine-azure rounded-xl border border-eugine-azure/20 text-sm font-bold flex items-center gap-2">
            <i class="fas fa-certificate"></i>
            Field Engineer Referral
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" x-data="{
        refCode: '{{ $refCode ?? 'BELUM ADA' }}',
        baseUrl: window.location.origin,
        selectedPlatform: 'whatsapp',
        get link() { return this.baseUrl + '/daftar/' + this.refCode },
        copy() {
            if(typeof copyToClipboard === 'function') {
                copyToClipboard(this.link);
            } else {
                navigator.clipboard.writeText(this.link);
                alert('Link disalin ke clipboard!');
            }
        }
    }">
        
        <!-- Link Generator Card -->
        <div class="md:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-eugine-navy p-6 text-white">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <i class="fas fa-share-nodes"></i>
                    Generator Link Pendaftaran
                </h2>
                <p class="text-[10px] opacity-70 mt-1 uppercase tracking-widest font-medium">Klik dari platform manapun akan terdeteksi otomatis.</p>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Highlighted Link Box -->
                <div class="p-5 bg-eugine-alabaster rounded-2xl border-2 border-dashed border-gray-200">
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-3">Link Pendaftaran Anda</label>
                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="flex-1 w-full bg-white border border-gray-200 rounded-xl p-3 flex items-center gap-3 overflow-hidden shadow-sm">
                            <i class="fas fa-link text-eugine-azure"></i>
                            <span class="text-sm font-bold truncate select-all text-gray-700" x-text="link"></span>
                        </div>
                        <button @click="copy()" class="w-full sm:w-auto bg-eugine-azure hover:bg-eugine-azure/90 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-eugine-azure/20 transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-copy"></i>
                            Salin Link
                        </button>
                    </div>
                </div>

                <!-- Platform Previews -->
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4">Target Platform</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <button @click="selectedPlatform = 'whatsapp'" :class="selectedPlatform == 'whatsapp' ? 'bg-green-50 border-green-200 shadow-sm' : 'bg-gray-50 border-transparent hover:bg-gray-100'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                            <i class="fab fa-whatsapp text-3xl text-green-500 mb-2"></i>
                            <span class="text-[10px] font-bold uppercase">WhatsApp</span>
                        </button>
                        <button @click="selectedPlatform = 'facebook'" :class="selectedPlatform == 'facebook' ? 'bg-blue-50 border-blue-200 shadow-sm' : 'bg-gray-50 border-transparent hover:bg-gray-100'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                            <i class="fab fa-facebook text-3xl text-blue-600 mb-2"></i>
                            <span class="text-[10px] font-bold uppercase">Facebook</span>
                        </button>
                        <button @click="selectedPlatform = 'instagram'" :class="selectedPlatform == 'instagram' ? 'bg-pink-50 border-pink-200 shadow-sm' : 'bg-gray-50 border-transparent hover:bg-gray-100'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                            <i class="fab fa-instagram text-3xl text-pink-600 mb-2"></i>
                            <span class="text-[10px] font-bold uppercase">Instagram</span>
                        </button>
                        <button @click="selectedPlatform = 'google'" :class="selectedPlatform == 'google' ? 'bg-red-50 border-red-200 shadow-sm' : 'bg-gray-50 border-transparent hover:bg-gray-100'" class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all">
                            <i class="fab fa-google text-3xl text-red-500 mb-2"></i>
                            <span class="text-[10px] font-bold uppercase">Google</span>
                        </button>
                    </div>
                </div>

                <!-- Footer Tip -->
                <div class="pt-6 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500 font-medium italic">
                    <span><i class="fas fa-info-circle mr-1"></i> Link ini terhubung permanen dengan akun Anda.</span>
                    <a :href="link" target="_blank" class="text-eugine-azure hover:underline">Preview Formulir <i class="fas fa-chevron-right ml-1 text-[8px]"></i></a>
                </div>
            </div>
        </div>

        <!-- Quick Stats Column -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 text-center">
                <h3 class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mb-2">Referral Code</h3>
                <div class="text-4xl font-extrabold text-eugine-azure font-mono tracking-tighter" x-text="refCode"></div>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="p-3 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="text-xl font-bold text-gray-800">{{ $totalLeads }}</div>
                        <div class="text-[9px] font-bold uppercase text-gray-400">Leads</div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="text-xl font-bold text-gray-800">{{ $totalClosing }}</div>
                        <div class="text-[9px] font-bold uppercase text-gray-400">Closing</div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900 p-5 rounded-3xl shadow-lg relative overflow-hidden group">
                <div class="absolute -right-4 -bottom-4 h-20 w-20 bg-eugine-azure/10 rounded-full blur-2xl group-hover:bg-eugine-azure/20 transition-all duration-700"></div>
                <h4 class="text-white text-xs font-bold flex items-center gap-2 mb-2 relative z-10">
                    <i class="fas fa-lightbulb text-yellow-400"></i>
                    Tips Sukses
                </h4>
                <p class="text-gray-400 text-[10px] leading-relaxed relative z-10">
                    Bagi pelanggan yang daftar lewat link Anda, pastikan data WiFi & Password diisi lengkap agar Anda bisa setting router lebih cepat!
                </p>
            </div>
        </div>
    </div>

    <!-- Leads Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="text-sm font-bold text-gray-800">Riwayat Pendaftar Anda</h3>
                <p class="text-[10px] text-gray-500 font-medium">Menampilkan 10 antrian pendaftaran terbaru melalui link Anda.</p>
            </div>
            <i class="fas fa-history text-gray-300"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="text-[10px] text-gray-400 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Nama Pelanggan</th>
                        <th class="px-6 py-4">Status Layanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($leads as $lead)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-500">{{ $lead->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-gray-800 block">{{ $lead->customer_name }}</span>
                            <span class="text-[10px] text-gray-400">{{ $lead->package->name ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-[9px] font-bold uppercase tracking-wider">
                                {{ $lead->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-16 text-center text-gray-400 italic">
                            <div class="flex flex-col items-center gap-2">
                                <i class="fas fa-users-slash text-3xl opacity-10"></i>
                                <span>Belum ada data pendaftar melalui link Anda.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
