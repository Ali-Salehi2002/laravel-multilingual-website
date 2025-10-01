	<nav id="sidebar" class="sidebar js-sidebar">
	<div class="sidebar-content js-simplebar">
		<a class="sidebar-brand" href="{{ url('/') }}">
        <span class="align-middle">Prss</span>
    </a>

	<ul class="sidebar-nav">
		<li class="sidebar-item {{Route::currentRouteName() == 'admin' ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin') }}">
            	<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">داشبورد</span>
            </a>
		</li> 

		<li class="sidebar-heade">فروش</li>

		<li class="sidebar-item {{ in_array(Route::currentRouteName(), ['daily-concrete-sales.index', 'daily-concrete-sales.create', 'daily-concrete-sales.edit']) ? 'active' : '' }}">
			<a class="sidebar-link" href="{{ route('daily-concrete-sales.create') }}">
				<i class="align-middle" data-feather="shopping-cart"></i>
				<span class="align-middle">فروش بتن</span>
			</a>
		</li>
		<li class="sidebar-item {{ in_array(Route::currentRouteName(), ['daily-concrete-sales.report']) ? 'active' : '' }}">
			<a class="sidebar-link" href="{{ route('daily-concrete-sales.report') }}">
				<i class="align-middle" data-feather="file-text"></i>
				<span class="align-middle">گزارش فروش بتن</span>
			</a>
		</li>

		
 		@can('view-sales')
			<li class="sidebar-item {{ in_array(Route::currentRouteName(), ['sales.index', 'sales.create', 'sales.edit', 'sales.show']) ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('sales.index') }}">
					<i class="align-middle" data-feather="dollar-sign"></i> 
					<span class="align-middle"> فرصت های فروش </span>
				</a>
			</li>
		@endcan

		@can('show-client_orders')
			<li class="sidebar-item {{ in_array(Route::currentRouteName(), ['client_orders.index', 'client_orders.show']) ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('client_orders.index') }}">
					<i class="align-middle" data-feather="file-text"></i> 
					<span class="align-middle">سفارشات مشتریان</span>
				</a>
			</li>
		@endcan

		@can('view-daily_reports')
			<li class="sidebar-item {{ in_array(Route::currentRouteName(), ['daily-reports.index', 'daily-reports.create', 'daily-reports.edit']) ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('daily-reports.index') }}">
					<i class="align-middle" data-feather="file"></i>
					<span class="align-middle">گزارش‌های روزانه</span>
				</a>
			</li>
		@endcan

		@can('maneger')
		<li class="sidebar-item {{ in_array(Route::currentRouteName(), ['sale.products.index', 'sale.products.create', 'sale.products.edit']) ? 'active' : '' }}">
			<a class="sidebar-link" href="{{ route('sale.products.index') }}">
				<i class="align-middle" data-feather="package"></i> 
				<span class="align-middle">محصولات فرصت‌های فروش</span>
			</a>
		</li>

		<li class="sidebar-item  {{in_array(Route::currentRouteName() , ['blogs.index' , 'blogs.create' , 'blogs.edit']) ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin/blogs') }}">
            	<i class="align-middle" data-feather="book"></i> <span class="align-middle"> مقالات </span>
            </a>
		</li>

		<li class="sidebar-item {{in_array(Route::currentRouteName() , ['projects.index' , 'projects.create' , 'projects.edit']) ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin/projects') }}">
                <i class="align-middle" data-feather="aperture"></i> <span class="align-middle"> پروژه ها </span>
            </a>
		</li>
		
		<li class="sidebar-item {{in_array(Route::currentRouteName() , ['categories.index' , 'categories.create' , 'categories.edit']) ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin/categories') }}">
            	<i class="align-middle" data-feather="grid"></i> <span class="align-middle"> دسته ها </span>
            </a>
		</li>

		<li class="sidebar-item {{in_array(Route::currentRouteName() , ['products.index' , 'products.create' , 'products.edit']) ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin/products') }}">
            	<i class="align-middle" data-feather="shopping-cart"></i> <span class="align-middle"> محصولات </span>
            </a>
		</li>
					
		<li class="sidebar-item {{in_array(Route::currentRouteName() , ['recruitment.index' , 'recruitment.details']) ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin/recruitment') }}">
            	<i class="align-middle" data-feather="clipboard"></i> <span class="align-middle"> فرم استخدام </span>
            </a>
		</li>

		<li class="sidebar-item {{in_array(Route::currentRouteName() , ['preview.index']) ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin/preview') }}">
            	<i class="align-middle" data-feather="layers"></i> <span class="align-middle"> پیش فرض ها </span>
            </a>
		</li>

		<li class="sidebar-item {{in_array(Route::currentRouteName() , ['recyclebin.index']) ? 'active' : ''}}">
			<a class="sidebar-link" href="{{ url('admin/recyclebin') }}">
            	<i class="align-middle" data-feather="trash-2"></i> <span class="align-middle"> بازیابی </span>
            </a>
		</li>
		@can('show-users')
			<li class="sidebar-item {{ in_array(Route::currentRouteName(), ['users.index', 'users.create', 'users.edit']) ? 'active' : '' }}">
				<a class="sidebar-link" href="{{ route('users.index') }}">
					<i class="align-middle" data-feather="users"></i>
					<span class="align-middle">کاربران</span>
				</a>
			</li>
		@endcan

		<li class="sidebar-item {{ Route::currentRouteName() === 'permissions.index' ? 'active' : '' }}">
			<a class="sidebar-link" href="{{ route('permissions.index') }}">
				<i class="align-middle" data-feather="lock"></i>
				<span class="align-middle">همه دسترسی‌ها</span>
			</a>
		</li>

		@endcan

					<!-- <li class="sidebar-header">
						ابزار
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="{{ url('admin/buttons') }}">
              <i class="align-middle" data-feather="square"></i> <span class="align-middle"> دکمه ها </span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="{{ url('admin/forms') }}">
              <i class="align-middle" data-feather="check-square"></i> <span class="align-middle"> فرم ها </span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="{{ url('admin/cards') }}">
              <i class="align-middle" data-feather="grid"></i> <span class="align-middle"> کارت ها </span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="{{ url('admin/typography') }}">
              <i class="align-middle" data-feather="align-left"></i> <span class="align-middle"> نگارش </span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="{{ url('admin/icons') }}">
              <i class="align-middle" data-feather="coffee"></i> <span class="align-middle"> آیکون ها </span>
            </a>
					</li>			 -->
	</ul>
	</div>
	</nav>