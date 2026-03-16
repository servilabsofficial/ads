<!-- Sidebar -->
<aside x-show="sidebarOpen || window.innerWidth >= 1024"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       :class="{ 'translate-x-0': sidebarOpen }"
       class="fixed top-0 left-0 z-40 w-64 h-screen bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex flex-col transition-transform lg:translate-x-0">

    <!-- Logo -->
    <div class="px-5 py-5 border-b border-gray-100 dark:border-gray-700">
        <a href="/dashboard/" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shadow-lg shadow-primary-500/25">
                <span class="material-icons-round text-white">campaign</span>
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-900 dark:text-white leading-tight">Marketing</h2>
                <p class="text-[10px] text-gray-400 font-medium uppercase tracking-wider">Manager Pro</p>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-3 py-4 overflow-y-auto sidebar-scroll">
        <div class="space-y-1">
            <p class="px-3 text-[10px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Main</p>

            <a href="/dashboard/" class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                <?php echo ($currentPage === 'dashboard' || $currentPage === 'index') && dirname($_SERVER['SCRIPT_NAME']) === '/dashboard' ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white'; ?>">
                <span class="material-icons-round text-xl <?php echo ($currentPage === 'dashboard' || $currentPage === 'index') && dirname($_SERVER['SCRIPT_NAME']) === '/dashboard' ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300'; ?>">dashboard</span>
                Dashboard
            </a>

            <a href="/clients/" class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                <?php echo $currentPage === 'clients' ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white'; ?>">
                <span class="material-icons-round text-xl <?php echo $currentPage === 'clients' ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300'; ?>">people</span>
                Clients
            </a>

            <a href="/ads/" class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                <?php echo $currentPage === 'ads' ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white'; ?>">
                <span class="material-icons-round text-xl <?php echo $currentPage === 'ads' ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300'; ?>">ads_click</span>
                Advertisements
            </a>
        </div>

        <div class="mt-6 space-y-1">
            <p class="px-3 text-[10px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">AI Tools</p>

            <a href="/reports/" class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                <?php echo $currentPage === 'reports' ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white'; ?>">
                <span class="material-icons-round text-xl <?php echo $currentPage === 'reports' ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300'; ?>">explore</span>
                Business Discovery
                <span class="ml-auto px-1.5 py-0.5 rounded-md bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 text-[10px] font-bold">AI</span>
            </a>

            <a href="/proposals/" class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                <?php echo $currentPage === 'proposals' ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white'; ?>">
                <span class="material-icons-round text-xl <?php echo $currentPage === 'proposals' ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300'; ?>">auto_awesome</span>
                Proposals
                <span class="ml-auto px-1.5 py-0.5 rounded-md bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 text-[10px] font-bold">AI</span>
            </a>
        </div>

        <div class="mt-6 space-y-1">
            <p class="px-3 text-[10px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">System</p>

            <a href="/settings/" class="nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                <?php echo $currentPage === 'settings' ? 'bg-primary-50 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white'; ?>">
                <span class="material-icons-round text-xl <?php echo $currentPage === 'settings' ? 'text-primary-500' : 'text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300'; ?>">settings</span>
                Settings
            </a>
        </div>
    </nav>

    <!-- Sidebar Footer -->
    <div class="px-4 py-4 border-t border-gray-100 dark:border-gray-700">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white text-sm font-bold">
                <?php echo strtoupper(substr($currentUser['name'] ?? 'A', 0, 1)); ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate"><?php echo e($currentUser['name'] ?? 'Admin'); ?></p>
                <p class="text-xs text-gray-400 truncate"><?php echo e($currentUser['email'] ?? 'admin@example.com'); ?></p>
            </div>
            <a href="/logout.php" class="p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" title="Logout">
                <span class="material-icons-round text-gray-400 text-lg">logout</span>
            </a>
        </div>
    </div>
</aside>
