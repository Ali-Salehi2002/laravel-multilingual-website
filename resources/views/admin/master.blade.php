<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="robots" content="noindex">
	
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="/img/icon/prss-light.png">

	<link rel="canonical" href="https://demo-basic.adminkit.io/" />

	<!-- seo -->
	{!! SEO::generate(true) !!}

	<link href="/css/app.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
	<!-- select2 -->
	<link href="/vendor/select2/select2.min.css" rel="stylesheet" />
	<script src="/vendor/select2/select2.min.js"></script>
	
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-financial/dist/chartjs-chart-financial.min.js"></script>

	
	<!-- file manager -->
	<link rel="stylesheet" href="{{ asset('vendor/file-manager/css/file-manager.css') }}">
	<script src="{{ asset('vendor/file-manager/js/file-manager.js') }}"></script>
	<!-- date picker -->
	<link rel="stylesheet" href="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.css">
	<script type="text/javascript" src="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.js"></script>
</head>

<body>
	@include('sweetalert::alert')
	
	<!-- 🔄 Dot-Wave Preloader -->
	<div id="preloader">
		<div class="dot-wave">
			<div class="dot-wave__dot"></div>
			<div class="dot-wave__dot"></div>
			<div class="dot-wave__dot"></div>
			<div class="dot-wave__dot"></div>
		</div>
	</div>

	<div class="wrapper">
		@include('admin.layouts.sidebar')

		<div class="main">

			@include('admin.layouts.navbar')

			<main class="content">
				@yield('content')
			</main>

		
		</div>
	</div>

	<script src="/js/app.js"></script>
	<script src="/js/ckeditor/ckeditor.js"></script>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
			const sidebar = document.querySelector(".js-sidebar");
			function setSidebarState() {
				if (!sidebar) return;
				if (window.innerWidth >= 992) {
					sidebar.classList.add("collapsed");
				} else {
					sidebar.classList.remove("collapsed");
				}
			}
			setSidebarState();
			window.addEventListener("resize", setSidebarState);
		});
	</script>

	<script>
	window.addEventListener("load", function () {
		const preloader = document.getElementById("preloader");
		preloader.classList.add("hidden");
		setTimeout(() => preloader.remove(), 600);
	});
	</script>


	@yield('script')
</body>

</html>