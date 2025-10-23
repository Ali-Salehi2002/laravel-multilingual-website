<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="flex items-center justify-between h-16 px-6">
        <!-- Left side - Sidebar toggle and dashboard link -->
        <div class="flex items-center space-x-4 space-x-reverse">
            <!-- Sidebar Toggle -->
            <button class="sidebar-toggle p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 lg:hidden">
                <i data-feather="menu" class="h-6 w-6"></i>
            </button>

            <!-- Dashboard Link -->
            <a href="{{ url('admin') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i data-feather="home" class="w-4 h-4 ml-2"></i>
                <span class="hidden md:inline">داشبورد</span>
            </a>
        </div>

        <!-- Right side - User menu -->
        <div class="flex items-center space-x-4 space-x-reverse">
            <!-- User Dropdown -->
            <div class="relative">
                <button class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" data-bs-toggle="dropdown">
                    <div class="flex items-center space-x-2 space-x-reverse">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                            <i data-feather="user" class="w-4 h-4 text-white"></i>
                        </div>
                        <span class="hidden md:block text-gray-700 font-medium">مدیریت</span>
                        <i data-feather="chevron-down" class="w-4 h-4 text-gray-500"></i>
                    </div>
                </button>
                
                <!-- Dropdown Menu -->
                <div class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200 hidden">
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                        <i data-feather="settings" class="w-4 h-4 ml-2"></i>
                        پنل مدیریت
                    </a>
                    <a href="{{ route('logout.perform') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                        <i data-feather="log-out" class="w-4 h-4 ml-2"></i>
                        خروج
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
