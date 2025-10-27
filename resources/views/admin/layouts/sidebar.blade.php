<aside id="sidebar" class="sidebar fixed top-0 right-0 z-50 h-screen w-64 bg-white shadow-lg transition-transform duration-300 translate-x-full lg:translate-x-0" dir="rtl">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="flex items-center justify-between h-14 px-5 bg-gradient-to-r from-slate-700 to-slate-800">
            <a href="{{ url('/') }}" class="text-white text-lg font-bold">Prss</a>
            <button class="sidebar-toggle text-white hover:text-gray-200 transition-colors">
                <i data-feather="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-2 py-3">
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ url('admin') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ Route::currentRouteName() == 'admin' ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="sliders" class="w-4 h-4 ml-2"></i>
                        <span>داشبورد</span>
                    </a>
                </li>

                <li class="px-3 pt-3 pb-1">
                    <h6 class="text-xs font-semibold text-gray-500 uppercase">منوی اصلی</h6>
                </li>

                @can('machineries.view')
                <li>
                    <a href="{{ route('machineries.section') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ request()->is('admin/machineries*') ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="truck" class="w-4 h-4 ml-2"></i>
                        <span>ماشین آلات و تجهیزات</span>
                    </a>
                </li>
                @endcan

                @can('sales.view')
                <li>
                    <a href="{{ route('sales-opportunities.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ request()->is('admin/sales-opportunities*') ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="trending-up" class="w-4 h-4 ml-2"></i>
                        <span>فرصت های فروش</span>
                    </a>
                </li>
                @endcan

                @can('helpers.view')
                <li>
                    <a href="{{ route('helpers-data.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ request()->is('admin/helpers-data*') ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="database" class="w-4 h-4 ml-2"></i>
                        <span>اطلاعات اولیه</span>
                    </a>
                </li>
                @endcan

                @can('tenders.view')
                <li>
                    <a href="{{ route('tenders.redirect') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ request()->is('admin/tenders*') ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="file-text" class="w-4 h-4 ml-2"></i>
                        <span>مناقصه</span>
                        @if(auth()->user()->can('tender-comments.create') && isset($uncommentedTendersCount) && $uncommentedTendersCount > 0)
                            <span class="mr-auto bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center font-bold">
                                {{ $uncommentedTendersCount }}
                            </span>
                        @endif
                    </a>
                </li>
                @endcan

                @can('daily-sales.view')
                <li>
                    <a href="{{ route('daily-sales.section') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ request()->is('admin/daily-sales*') ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="calendar" class="w-4 h-4 ml-2"></i>
                        <span>فروش روزانه</span>
                    </a>
                </li>
                @endcan

                @can('daily-reports.view')
                <li>
                    <a href="{{ route('daily-reports.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ request()->is('admin/daily-reports*') ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="clipboard" class="w-4 h-4 ml-2"></i>
                        <span>گزارش روزانه کارگاه بتن</span>
                    </a>
                </li>
                @endcan

                <li class="px-3 pt-3 pb-1">
                    <h6 class="text-xs font-semibold text-gray-500 uppercase">فروش</h6>
                </li>

                @can('maneger')
                <li>
                    <a href="{{ url('admin/blogs') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ in_array(Route::currentRouteName(), ['blogs.index', 'blogs.create', 'blogs.edit']) ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="book" class="w-4 h-4 ml-2"></i>
                        <span>مقالات</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/projects') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ in_array(Route::currentRouteName(), ['projects.index', 'projects.create', 'projects.edit']) ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="aperture" class="w-4 h-4 ml-2"></i>
                        <span>پروژه ها</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/categories') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ in_array(Route::currentRouteName(), ['categories.index', 'categories.create', 'categories.edit']) ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="grid" class="w-4 h-4 ml-2"></i>
                        <span>دسته ها</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/products') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ in_array(Route::currentRouteName(), ['products.index', 'products.create', 'products.edit']) ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="shopping-cart" class="w-4 h-4 ml-2"></i>
                        <span>محصولات</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/recruitment') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ in_array(Route::currentRouteName(), ['recruitment.index', 'recruitment.details']) ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="clipboard" class="w-4 h-4 ml-2"></i>
                        <span>فرم استخدام</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/preview') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ in_array(Route::currentRouteName(), ['preview.index']) ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="layers" class="w-4 h-4 ml-2"></i>
                        <span>پیش فرض ها</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/recyclebin') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 rounded-lg hover:bg-slate-100 hover:text-slate-700 transition-colors {{ in_array(Route::currentRouteName(), ['recyclebin.index']) ? 'bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md' : '' }}">
                        <i data-feather="trash-2" class="w-4 h-4 ml-2"></i>
                        <span>بازیابی</span>
                    </a>
                </li>
                @endcan
            </ul>
        </nav>
    </div>
</aside>
