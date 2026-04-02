<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Technician Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-eugine-alabaster text-eugine-onyx font-sans antialiased min-h-screen selection:bg-eugine-azure selection:text-white" x-data="{ sidebarOpen: false }">
    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/50 z-40 lg:hidden" @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed top-0 left-0 z-50 w-64 h-screen bg-eugine-navy border-r border-white/5 shadow-xl transition-transform lg:translate-x-0">
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 bg-black/20 border-b border-white/10 shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-eugine-azure rounded-xl flex items-center justify-center shadow-lg shadow-eugine-azure/30">
                    <i class="fas fa-tools text-white"></i>
                </div>
                <span class="text-xl font-bold text-white">Technician</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="p-4 space-y-2 overflow-y-auto" style="max-height: calc(100vh - 140px);">
            <a href="{{ route('technician.dashboard') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('technician.dashboard') ? 'bg-eugine-azure/20 text-white shadow-inner font-medium border border-eugine-azure/30' : '' }}">
                <i class="fas fa-home w-5 mr-3 {{ request()->routeIs('technician.dashboard') ? 'text-eugine-azure' : '' }}"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('technician.tasks') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('technician.tasks*') ? 'bg-eugine-azure/20 text-white shadow-inner font-medium border border-eugine-azure/30' : '' }}">
                <i class="fas fa-tasks w-5 mr-3 {{ request()->routeIs('technician.tasks*') ? 'text-eugine-azure' : '' }}"></i>
                <span>Tugas Saya</span>
            </a>
            <a href="{{ route('technician.installations') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('technician.installations*') ? 'bg-eugine-azure/20 text-white shadow-inner font-medium border border-eugine-azure/30' : '' }}">
                <i class="fas fa-plug w-5 mr-3 {{ request()->routeIs('technician.installations*') ? 'text-eugine-azure' : '' }}"></i>
                <span>Instalasi</span>
            </a>
            <a href="{{ route('technician.repairs') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('technician.repairs*') ? 'bg-eugine-azure/20 text-white shadow-inner font-medium border border-eugine-azure/30' : '' }}">
                <i class="fas fa-wrench w-5 mr-3 {{ request()->routeIs('technician.repairs*') ? 'text-eugine-azure' : '' }}"></i>
                <span>Perbaikan</span>
            </a>
            <a href="{{ route('technician.map') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('technician.map*') ? 'bg-eugine-azure/20 text-white shadow-inner font-medium border border-eugine-azure/30' : '' }}">
                <i class="fas fa-map-marked-alt w-5 mr-3 {{ request()->routeIs('technician.map*') ? 'text-eugine-azure' : '' }}"></i>
                <span>Peta Jaringan</span>
            </a>
            <a href="{{ route('technician.marketing.dashboard') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('technician.marketing.*') ? 'bg-eugine-azure/20 text-white shadow-inner font-medium border border-eugine-azure/30' : '' }}">
                <i class="fas fa-bullhorn w-5 mr-3 {{ request()->routeIs('technician.marketing.*') ? 'text-eugine-azure' : '' }}"></i>
                <span>Marketing / REF</span>
            </a>
            <a href="{{ route('technician.profile') }}" class="flex items-center px-4 py-3 text-gray-300 rounded-xl hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->routeIs('technician.profile*') ? 'bg-eugine-azure/20 text-white shadow-inner font-medium border border-eugine-azure/30' : '' }}">
                <i class="fas fa-user-cog w-5 mr-3 {{ request()->routeIs('technician.profile*') ? 'text-eugine-azure' : '' }}"></i>
                <span>Profil</span>
            </a>
        </nav>

        <!-- Logout -->
        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/20 to-transparent shrink-0">
            <form action="{{ route('technician.logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center justify-center w-full px-4 py-3 text-gray-400 hover:bg-red-500/20 hover:text-red-400 border border-transparent hover:border-red-500/30 rounded-xl transition-all duration-200 font-medium">
                    <i class="fas fa-sign-out-alt w-5 mr-3"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="lg:ml-64">
        <!-- Top Bar -->
        <header class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-100 sticky top-0 z-30 transition-all duration-300">
            <div class="flex items-center justify-between px-6 h-16">
                <button @click="sidebarOpen = true" class="lg:hidden text-eugine-onyx hover:text-eugine-azure transition-colors">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div class="flex items-center space-x-4 ml-auto hover:bg-gray-50 border border-transparent hover:border-gray-200 rounded-xl px-3 py-2 cursor-pointer transition-all duration-300">
                    <div class="text-right hidden sm:block">
                        <span class="text-sm font-bold text-eugine-onyx block">{{ Auth::user()->name ?? 'Technician' }}</span>
                        <span class="text-xs text-gray-500 font-medium tracking-wide">Field Engineer</span>
                    </div>
                    <div class="w-10 h-10 bg-eugine-navy border border-white shadow-md rounded-full flex items-center justify-center">
                        <i class="fas fa-tools text-white"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 lg:p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    <!-- Admin Theme Customizer Island (Floating) -->
    <div id="admin-theme-customizer-island"></div>
    @vite(['resources/js/Admin/admin-theme-island.tsx'])
</body>
</html>
