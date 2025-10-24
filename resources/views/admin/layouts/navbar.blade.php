<nav class="bg-white shadow-md border-b border-gray-100 sticky top-0 z-30">
    <div class="flex items-center justify-between h-16 px-4 md:px-6">
        <!-- Right - Menu Toggle & Dashboard Button -->
        <div class="flex items-center gap-3">
            <!-- Menu Toggle (All Screen Sizes) -->
            <button class="sidebar-toggle p-2.5 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-all duration-200">
                <i data-feather="menu" class="w-5 h-5"></i>
            </button>
            
            <!-- Dashboard Button -->
            <a href="{{ url('admin') }}" class="group inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 text-white text-sm font-medium rounded-lg hover:from-blue-700 hover:to-blue-600 transition-all duration-200 shadow-sm hover:shadow-md">
                <i data-feather="home" class="w-4 h-4 group-hover:scale-110 transition-transform duration-200"></i>
                <span class="hidden sm:inline">داشبورد</span>
            </a>

            <!-- Quick Stats (Optional) -->
            <div class="hidden xl:flex items-center gap-2 mr-4 px-3 py-2 bg-gray-50 rounded-lg">
                <i data-feather="clock" class="w-4 h-4 text-gray-500"></i>
                <span class="text-sm text-gray-600" id="current-time"></span>
            </div>

            <!-- Persian Date Display -->
            <div class="hidden lg:flex items-center gap-2 mr-3 px-3 py-2 bg-gray-50 rounded-lg">
                <i data-feather="calendar" class="w-4 h-4 text-gray-500"></i>
                <span class="text-sm text-gray-600" id="persian-date"></span>
            </div>
        </div>

        <!-- Left - User Dropdown -->
        <div class="flex items-center gap-2">
            <!-- Dark Mode Toggle -->
            <button id="theme-toggle" class="p-2.5 rounded-lg text-gray-600 hover:bg-gray-100 transition-all duration-200" title="تغییر تم">
                <i data-feather="moon" class="w-5 h-5"></i>
            </button>

            <!-- User Dropdown -->
            <div class="dropdown relative">
                <button class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 transition-all duration-200" 
                        type="button" 
                        id="userDropdown"
                        aria-expanded="false">
                    <!-- User Avatar -->
                    <div class="relative">
                        <div class="w-9 h-9 bg-gradient-to-br from-blue-600 to-blue-500 rounded-full flex items-center justify-center ring-2 ring-blue-100 shadow-sm">
                            <i data-feather="user" class="w-4 h-4 text-white"></i>
                        </div>
                        <span class="absolute -bottom-0.5 -left-0.5 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                    </div>
                    
                    <!-- User Name -->
                    <div class="hidden lg:block text-right">
                        <div class="text-sm font-semibold text-gray-800">{{ Auth::user()->name ?? 'مدیریت' }}</div>
                        <div class="text-xs text-gray-500">مدیر سیستم</div>
                    </div>
                    
                    <!-- Chevron Icon -->
                    <i data-feather="chevron-down" class="w-4 h-4 text-gray-500 hidden sm:block"></i>
                </button>
                
                <!-- Dropdown Menu -->
                <ul class="dropdown-menu absolute left-0 top-full mt-2 bg-white shadow-lg border border-gray-200 rounded-xl opacity-0 invisible transition-all duration-200 z-50" 
                    aria-labelledby="userDropdown" 
                    style="min-width: 200px;">
                    <!-- User Info Header -->
                    <li class="px-4 py-3 border-b border-gray-100">
                        <div class="text-sm font-semibold text-gray-800">{{ Auth::user()->name ?? 'مدیریت' }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">{{ Auth::user()->email ?? 'admin@example.com' }}</div>
                    </li>
                    
                    <!-- Menu Items -->
                    <li>
                        <a class="dropdown-item flex items-center gap-2 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors" 
                           href="{{ route('admin.dashboard') }}">
                            <i data-feather="user" class="w-4 h-4"></i>
                            <span>پروفایل </span>
                        </a>
                    </li>
                    <!-- Divider -->
                    <li><hr class="dropdown-divider my-1"></li>
                    
                    <!-- Logout -->
                    <li>
                        <a class="dropdown-item flex items-center gap-2 px-4 py-2.5 text-red-600 hover:bg-red-50 transition-colors" 
                           href="{{ route('logout.perform') }}">
                            <i data-feather="log-out" class="w-4 h-4"></i>
                            <span>خروج</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
