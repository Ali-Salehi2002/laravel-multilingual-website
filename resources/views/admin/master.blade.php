<!DOCTYPE html>
<html lang="fa" dir="rtl"> 
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="پنل مدیریت سیستم">
	<meta name="author" content="Pishro">
	<meta name="keywords" content="پنل مدیریت, dashboard, admin, مدیریت">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="robots" content="noindex">
	
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="/img/icon/prss-light.png">

	<!-- SEO -->
	{!! SEO::generate(true) !!}

	<!-- Vite Assets (includes Tailwind CSS & Bootstrap 5) -->
	@vite(['resources/css/app.css', 'resources/js/app.js'])
	
	<!-- Bootstrap 5 CSS (Fallback CDN) -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	
	<!-- Admin Custom CSS -->
	<link href="{{ asset('css/admin.css') }}" rel="stylesheet">
	
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
	
	<!-- Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	
	<!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
	
	<!-- Select2 -->
	<link href="/vendor/select2/select2.min.css" rel="stylesheet" />
	<script src="/vendor/select2/select2.min.js"></script>
	
	<!-- SweetAlert2 -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<!-- Charts -->
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-financial/dist/chartjs-chart-financial.min.js"></script>

	<!-- Feather Icons -->
	<script src="https://unpkg.com/feather-icons"></script>

	<!-- File Manager -->
	<link rel="stylesheet" href="{{ asset('vendor/file-manager/css/file-manager.css') }}">
	<script src="{{ asset('vendor/file-manager/js/file-manager.js') }}"></script>
	
	<!-- Persian Date Picker -->
	<link rel="stylesheet" href="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.css">
	<script type="text/javascript" src="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.js"></script>

	<!-- Custom Styles Stack -->
	@stack('styles')
	
	<!-- Preloader Styles -->
	<style>
		#preloader {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: #f9fafb;
			display: flex;
			justify-content: center;
			align-items: center;
			z-index: 9999;
			transition: opacity 0.3s ease, visibility 0.3s ease;
		}
		
		.dark #preloader {
			background-color: #1a202c;
		}
		
		#preloader.fade-out {
			opacity: 0;
			visibility: hidden;
		}
		
		.preloader-spinner {
			width: 50px;
			height: 50px;
			border: 4px solid #e5e7eb;
			border-top-color: #3b82f6;
			border-radius: 50%;
			animation: spin 0.8s linear infinite;
		}
		
		.dark .preloader-spinner {
			border-color: #4a5568;
			border-top-color: #60a5fa;
		}
		
		@keyframes spin {
			to { transform: rotate(360deg); }
		}
	</style>
	
	<!-- Apply Dark Mode Immediately (Before Page Renders) -->
	<script>
		// This runs before the page renders to prevent flash
		(function() {
			const theme = localStorage.getItem('theme');
			if (theme === 'dark') {
				document.documentElement.classList.add('dark');
			}
		})();
	</script>
</head>

<body class="bg-gray-50 font-vazir" dir="rtl">
	<!-- Preloader -->
	<div id="preloader">
		<div class="preloader-spinner"></div>
	</div>
	

	@include('sweetalert::alert')
	
	<div class="flex h-screen bg-gray-50">
		<!-- Sidebar -->
		@include('admin.layouts.sidebar')

		<!-- Main Content -->
		<div id="main-content" class="flex-1 flex flex-col overflow-hidden transition-all duration-300 lg:mr-64">
			<!-- Navbar -->
			@include('admin.layouts.navbar')

		<!-- Content -->
		<main class="flex-1 overflow-x-hidden overflow-y-auto bg-white pt-4 sm:pt-6">
			@yield('content')
		</main>
		</div>
	</div>

	<!-- Bootstrap 5 JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
	
	<!-- Scripts -->
	<script src="/js/admin.js"></script>
	<script src="/js/ckeditor/ckeditor.js"></script>

	@yield('script')
</body>
</html>
