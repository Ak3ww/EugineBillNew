@extends('layouts.enterprise.admin')

@section('title', 'Network Cleanup Hub | EugineBill')

@section('content')
<div class="p-8 max-w-4xl mx-auto space-y-12 animate-in fade-in slide-in-from-bottom-10 duration-1000">
    <!-- Header -->
    <div class="text-center space-y-4">
        <div class="inline-flex items-center gap-3 bg-brand-indigo/5 border border-brand-indigo/10 px-6 py-2 rounded-full">
            <div class="w-2 h-2 rounded-full bg-brand-indigo animate-pulse"></div>
            <span class="text-[10px] font-black uppercase tracking-widest text-brand-indigo italic">Terminal_Cleanup_Protocol</span>
        </div>
        <h1 class="text-4xl font-black text-slate-900 italic tracking-tight uppercase leading-none font-outfit">KICK_&_CLEAN_MASTER</h1>
        <p class="text-sm font-medium text-slate-400 italic max-w-lg mx-auto">
            Gunakan perintah di bawah ini untuk menghapus seluruh sisa konfigurasi Billing dari Mikrotik Anda secara bersih dan merata.
        </p>
    </div>

    <!-- Cleanup Card -->
    <div class="bg-white border border-slate-200 p-12 rounded-[3.5rem] shadow-2xl relative overflow-hidden group">
        <div class="absolute inset-0 bg-brand-indigo/[0.02] opacity-0 group-hover:opacity-100 transition-opacity"></div>
        
        <div class="relative space-y-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 bg-danger-rose/5 rounded-3xl flex items-center justify-center text-danger-rose border border-danger-rose/10 shadow-inner">
                        <i data-lucide="shield-alert" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <h3 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 italic mb-1">CLEANUP_SCRIPT_BLOCK</h3>
                        <p class="text-lg font-black text-slate-900 uppercase italic leading-none font-outfit">PURGE_MANAGED_CONFIGS</p>
                    </div>
                </div>
                <button onclick="copyCleanupScript()" class="bg-danger-rose hover:bg-rose-700 text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-xl shadow-danger-rose/20 hover:scale-[1.02] active:scale-95">
                    COPY_PURGE_COMMANDS
                </button>
            </div>

            <!-- Terminal Block -->
            <div class="relative overflow-hidden rounded-[2.5rem] border border-slate-200 bg-slate-50 shadow-inner group/terminal">
                <div class="flex items-center justify-between px-6 py-4 bg-white border-b border-slate-200">
                    <div class="flex gap-2">
                        <div class="w-3 h-3 rounded-full bg-slate-200"></div>
                        <div class="w-3 h-3 rounded-full bg-slate-200"></div>
                        <div class="w-3 h-3 rounded-full bg-slate-200"></div>
                    </div>
                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic">routeros — destructive_purge</span>
                </div>
                
                <div class="p-8 sm:p-10">
<pre id="cleanup-script" class="text-danger-rose text-[12px] font-mono font-bold leading-relaxed whitespace-pre-wrap break-all">
/ip firewall filter remove [find comment~"Managed by EugineBill"]
/ip firewall nat remove [find comment~"Managed by EugineBill"]
/radius remove [find comment~"Managed by EugineBill"]
/interface l2tp-client remove [find comment~"Managed by EugineBill"]
/interface wireguard remove [find comment~"Managed by EugineBill"]
/ip service set api address="" port=8728 disabled=no
/system identity set name="Mikrotik-Clean"
</pre>
                </div>
            </div>

            <!-- Warning Info -->
            <div class="flex items-start gap-4 p-6 bg-slate-50 rounded-3xl border border-slate-100 italic font-outfit">
                <i data-lucide="info" class="w-5 h-5 text-slate-400 shrink-0"></i>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-tight leading-relaxed">
                    Instruksi: Tempelkan kode di atas ke Terminal Winbox. Seluruh pengaturan dengan komentar <span class="bg-white px-2 py-0.5 rounded border border-slate-200 text-brand-indigo font-black">Managed by EugineBill</span> akan dihapus seketika.
                </p>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="text-center">
        <a href="{{ route('admin.settings.mikrotik.index') }}" class="inline-flex items-center gap-3 text-slate-400 hover:text-brand-indigo transition-colors text-[10px] font-black uppercase tracking-widest italic group">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            KEMBALI_KE_REGISTRY
        </a>
    </div>
</div>

<script>
function copyCleanupScript() {
    const script = document.getElementById('cleanup-script').innerText;
    navigator.clipboard.writeText(script).then(() => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'KODE BERHASIL DISALIN!',
            showConfirmButton: false,
            timer: 3000,
            background: '#ffffff',
            customClass: {
                title: 'text-[10px] font-black uppercase tracking-widest text-slate-900 font-outfit'
            }
        });
    });
}
</script>
@endsection
