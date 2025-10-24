<aside id="sidebar" class="sidebar fixed top-0 right-0 z-50 h-screen w-64 bg-white shadow-lg transition-transform duration-300 translate-x-full lg:translate-x-0" dir="rtl">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="flex items-center justify-between h-16 px-6 bg-blue-600">
            <a href="{{ url('/') }}" class="text-white text-xl font-bold">Prss</a>
            <button class="sidebar-toggle text-white hover:text-gray-200 transition-colors">
                <i data-feather="x" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-4">
            <ul class="space-y-1">
                <li>
                    <a href="{{ url('admin') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ Route::currentRouteName() == 'admin' ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="sliders" class="w-5 h-5 ml-3"></i>
                        <span>داشبورد</span>
                    </a>
                </li>

                <li class="px-4 pt-4 pb-2">
                    <h6 class="text-xs font-semibold text-gray-500 uppercase">فروش</h6>
                </li>

                @can('maneger')
                <li>
                    <a href="{{ url('admin/blogs') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ in_array(Route::currentRouteName(), ['blogs.index', 'blogs.create', 'blogs.edit']) ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="book" class="w-5 h-5 ml-3"></i>
                        <span>مقالات</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/projects') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ in_array(Route::currentRouteName(), ['projects.index', 'projects.create', 'projects.edit']) ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="aperture" class="w-5 h-5 ml-3"></i>
                        <span>پروژه ها</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/categories') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ in_array(Route::currentRouteName(), ['categories.index', 'categories.create', 'categories.edit']) ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="grid" class="w-5 h-5 ml-3"></i>
                        <span>دسته ها</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/products') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ in_array(Route::currentRouteName(), ['products.index', 'products.create', 'products.edit']) ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="shopping-cart" class="w-5 h-5 ml-3"></i>
                        <span>محصولات</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/recruitment') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ in_array(Route::currentRouteName(), ['recruitment.index', 'recruitment.details']) ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="clipboard" class="w-5 h-5 ml-3"></i>
                        <span>فرم استخدام</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/preview') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ in_array(Route::currentRouteName(), ['preview.index']) ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="layers" class="w-5 h-5 ml-3"></i>
                        <span>پیش فرض ها</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/recyclebin') }}" class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors {{ in_array(Route::currentRouteName(), ['recyclebin.index']) ? 'bg-blue-100 text-blue-600' : '' }}">
                        <i data-feather="trash-2" class="w-5 h-5 ml-3"></i>
                        <span>بازیابی</span>
                    </a>
                </li>
                @endcan
            </ul>
        </nav>
    </div>
</aside>
