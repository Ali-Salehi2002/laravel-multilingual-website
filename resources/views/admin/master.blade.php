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

	<!-- seo -->
	{!! SEO::generate(true) !!}

	@vite(['resources/css/app.css', 'resources/js/app.js'])
	<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
	
	<!-- select2 -->
	<link href="/vendor/select2/select2.min.css" rel="stylesheet" />
	<script src="/vendor/select2/select2.min.js"></script>
	
	<!-- SweetAlert2 -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<!-- Charts -->
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-financial/dist/chartjs-chart-financial.min.js"></script>

	<!-- Feather Icons -->
	<script src="https://unpkg.com/feather-icons"></script>

	<!-- file manager -->
	<link rel="stylesheet" href="{{ asset('vendor/file-manager/css/file-manager.css') }}">
	<script src="{{ asset('vendor/file-manager/js/file-manager.js') }}"></script>
	
	<!-- Persian date picker -->
	<link rel="stylesheet" href="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.css">
	<script type="text/javascript" src="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.js"></script>
</head>

<body class="bg-gray-50 font-vazir" dir="rtl">
	@include('sweetalert::alert')
	
	<!-- Main Layout Container -->
	<div class="flex h-screen bg-gray-50">
		<!-- Sidebar -->
		@include('admin.layouts.sidebar')

		<!-- Main Content Area -->
		<div class="flex-1 flex flex-col overflow-hidden">
			<!-- Top Navigation -->
			@include('admin.layouts.navbar')

			<!-- Page Content -->
			<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
				<div class="container mx-auto px-6 py-8">
					@yield('content')
				</div>
			</main>
		</div>
	</div>

	<!-- Custom Admin JavaScript -->
	<script src="/js/admin.js"></script>
	<script src="/js/ckeditor/ckeditor.js"></script>

	@yield('script')
</body>

</html>