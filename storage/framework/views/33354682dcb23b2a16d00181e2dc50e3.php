<!-- Sidebar -->
<div class="fixed inset-y-0 left-0 z-50 w-64 bg-blue-600 border-r border-white/10 shadow-xl transform transition-transform duration-300 ease-in-out lg:translate-x-0 flex flex-col" 
     :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 bg-black/20 border-b border-white/10 shrink-0">
        <div class="flex items-center space-x-3">
            <div class="h-10 w-10 bg-blue-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                <i class="fas fa-network-wired text-white"></i>
            </div>
            <span class="text-white font-bold text-xl tracking-wide"><?php echo e(companyName()); ?></span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-4 px-4 space-y-1 overflow-y-auto" style="max-height: calc(100vh - 180px);">
        
        <!-- Main Menu -->
        <!-- Menu Items di bawah ini dipaksa menggunakan arbitrary values warna biru agar kebal error tailwind -->
        <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2 mt-4">Main Menu</p>
        
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-home w-5 mr-3 <?php echo e(request()->routeIs('admin.dashboard') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="<?php echo e(route('admin.customers.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.customers.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-users w-5 mr-3 <?php echo e(request()->routeIs('admin.customers.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Customers</span>
        </a>
        
        <a href="<?php echo e(route('admin.packages.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.packages.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-box w-5 mr-3 <?php echo e(request()->routeIs('admin.packages.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Packages</span>
        </a>
        
        <a href="<?php echo e(route('admin.invoices.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.invoices.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-file-invoice w-5 mr-3 <?php echo e(request()->routeIs('admin.invoices.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Invoices</span>
        </a>
        
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.orders.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-shopping-cart w-5 mr-3 <?php echo e(request()->routeIs('admin.orders.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Orders</span>
            <?php $pendingOrders = cache()->remember('sidebar_pending_orders', 60, fn() => \App\Models\Order::where('status', 'pending')->count() ?? 0); ?>
            <?php if($pendingOrders > 0): ?>
            <span class="ml-auto bg-blue-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm"><?php echo e($pendingOrders); ?></span>
            <?php endif; ?>
        </a>

        <!-- Staff -->
        <div class="border-t border-white/5 my-4"></div>
        <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Staff</p>
        
        <a href="<?php echo e(route('admin.technicians.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.technicians.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-tools w-5 mr-3 <?php echo e(request()->routeIs('admin.technicians.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Technicians</span>
        </a>
        
        <a href="<?php echo e(route('admin.collectors.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.collectors.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-hand-holding-usd w-5 mr-3 <?php echo e(request()->routeIs('admin.collectors.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Collectors</span>
        </a>
        
        <a href="<?php echo e(route('admin.agents.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.agents.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-user-tie w-5 mr-3 <?php echo e(request()->routeIs('admin.agents.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Agents</span>
        </a>
        
        <!-- Network -->
        <div class="border-t border-white/5 my-4"></div>
        <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Network</p>
        

        <a href="<?php echo e(route('admin.olt.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.olt.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-broadcast-tower w-5 mr-3 <?php echo e(request()->routeIs('admin.olt.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>OLT Management</span>
        </a>
        
        <a href="<?php echo e(route('admin.vouchers.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.vouchers.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-ticket-alt w-5 mr-3 <?php echo e(request()->routeIs('admin.vouchers.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Vouchers</span>
        </a>
        
        <a href="<?php echo e(route('admin.network.odps.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.network.odps.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-project-diagram w-5 mr-3 <?php echo e(request()->routeIs('admin.network.odps.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>ODP Management</span>
        </a>
        
        <a href="<?php echo e(route('admin.network.map')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.network.map') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-map-marked-alt w-5 mr-3 <?php echo e(request()->routeIs('admin.network.map') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Network Map</span>
        </a>
        
        <!-- Services -->
        <div class="border-t border-white/5 my-4"></div>
        <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Services</p>
        
        <a href="<?php echo e(route('admin.mikrotik.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.mikrotik.index') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-server w-5 mr-3 <?php echo e(request()->routeIs('admin.mikrotik.index') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Mikrotik</span>
        </a>
        
        <a href="<?php echo e(route('admin.mikrotik.sync.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.mikrotik.sync.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-sync-alt w-5 mr-3 <?php echo e(request()->routeIs('admin.mikrotik.sync.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Mikrotik Sync</span>
        </a>
        
        <a href="<?php echo e(route('admin.radius.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.radius.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-shield-alt w-5 mr-3 <?php echo e(request()->routeIs('admin.radius.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>RADIUS</span>
        </a>
        
        <a href="<?php echo e(route('admin.cpe.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.cpe.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-wifi w-5 mr-3 <?php echo e(request()->routeIs('admin.cpe.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>CPE / ONU</span>
        </a>
        
        <a href="<?php echo e(route('admin.snmp.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.snmp.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-chart-line w-5 mr-3 <?php echo e(request()->routeIs('admin.snmp.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>SNMP Monitor</span>
        </a>
        
        <a href="<?php echo e(route('admin.ip-monitor.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.ip-monitor.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-network-wired w-5 mr-3 <?php echo e(request()->routeIs('admin.ip-monitor.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>IP Monitor</span>
            <?php $downIps = cache()->remember('sidebar_down_ips', 60, fn() => \App\Models\IpMonitor::active()->down()->count() ?? 0); ?>
            <?php if($downIps > 0): ?>
            <span class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm"><?php echo e($downIps); ?></span>
            <?php endif; ?>
        </a>
        
        <a href="<?php echo e(route('admin.whatsapp.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.whatsapp.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fab fa-whatsapp w-5 mr-3 <?php echo e(request()->routeIs('admin.whatsapp.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>WhatsApp</span>
        </a>
        
        <a href="<?php echo e(route('admin.payment.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.payment.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-credit-card w-5 mr-3 <?php echo e(request()->routeIs('admin.payment.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Payment Gateway</span>
        </a>

        <!-- Reports -->
        <div class="border-t border-white/5 my-4"></div>
        <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Reports</p>
        
        <a href="<?php echo e(route('admin.reports.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.reports.index') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-chart-bar w-5 mr-3 <?php echo e(request()->routeIs('admin.reports.index') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Overview</span>
        </a>
        
        <a href="<?php echo e(route('admin.reports.daily')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.reports.daily') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-calendar-day w-5 mr-3 <?php echo e(request()->routeIs('admin.reports.daily') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Daily Report</span>
        </a>
        
        <a href="<?php echo e(route('admin.reports.monthly')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.reports.monthly') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-calendar-alt w-5 mr-3 <?php echo e(request()->routeIs('admin.reports.monthly') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Monthly Report</span>
        </a>
        
        <!-- Support -->
        <div class="border-t border-white/5 my-4"></div>
        <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Support</p>
        
        <a href="<?php echo e(route('admin.tickets.index')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.tickets.*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-headset w-5 mr-3 <?php echo e(request()->routeIs('admin.tickets.*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Tickets</span>
            <?php $openTickets = cache()->remember('sidebar_open_tickets', 60, fn() => \App\Models\Ticket::whereIn('status', ['open', 'in_progress'])->count() ?? 0); ?>
            <?php if($openTickets > 0): ?>
            <span class="ml-auto bg-blue-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm"><?php echo e($openTickets); ?></span>
            <?php endif; ?>
        </a>
        
        <!-- Settings -->
        <div class="border-t border-white/5 my-4"></div>
        <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Settings</p>
        
        <a href="<?php echo e(route('admin.settings.integrations')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.settings.integrations') || request()->routeIs('admin.settings.mikrotik*') || request()->routeIs('admin.settings.radius*') || request()->routeIs('admin.settings.genieacs*') || request()->routeIs('admin.settings.whatsapp*') || request()->routeIs('admin.settings.midtrans*') || request()->routeIs('admin.settings.xendit*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-plug w-5 mr-3 <?php echo e(request()->routeIs('admin.settings.integrations') || request()->routeIs('admin.settings.mikrotik*') || request()->routeIs('admin.settings.radius*') || request()->routeIs('admin.settings.genieacs*') || request()->routeIs('admin.settings.whatsapp*') || request()->routeIs('admin.settings.midtrans*') || request()->routeIs('admin.settings.xendit*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>Integrasi</span>
        </a>
        
        <a href="<?php echo e(route('admin.api-docs')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.api-docs') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-code w-5 mr-3 <?php echo e(request()->routeIs('admin.api-docs') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>API Docs</span>
        </a>
        
        <a href="<?php echo e(route('admin.settings')); ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-200 <?php echo e(request()->routeIs('admin.settings') && !request()->is('admin/settings/*') ? 'bg-blue-500/20 text-white shadow-inner font-medium border border-blue-500/30' : ''); ?>">
            <i class="fas fa-cog w-5 mr-3 <?php echo e(request()->routeIs('admin.settings') && !request()->is('admin/settings/*') ? 'text-[#3b82f6]' : ''); ?>"></i>
            <span>General</span>
        </a>
    </nav>

    <!-- Logout -->
    <div class="mt-auto p-4 bg-gradient-to-t from-black/20 to-transparent shrink-0">
        <div class="flex space-x-2">
            <a href="<?php echo e(route('admin.change-password')); ?>" class="flex-1 flex items-center justify-center px-3 py-2.5 text-gray-400 hover:bg-white/5 hover:text-white rounded-xl transition-all duration-200 text-sm font-medium">
                <i class="fas fa-key mr-2"></i>Password
            </a>
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="flex-1">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full flex items-center justify-center px-3 py-2.5 text-gray-400 hover:bg-red-500/20 hover:text-red-400 border border-transparent hover:border-red-500/30 rounded-xl transition-all duration-200 text-sm font-medium">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                </button>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/admin/partials/sidebar.blade.php ENDPATH**/ ?>