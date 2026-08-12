<!doctype html>
<html lang="en" class=" layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-skin="default" data-bs-theme="light" data-assets-path="{{ asset('backend/assets/') }}/" data-template="vertical-menu-template">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
	<meta name="robots" content="noindex, nofollow">
	<title>@yield('title', 'Backoffice') | Max Cinema</title>

	<!-- Favicon -->
	<link rel="icon" type="image/x-icon" href="{{ asset('backend/assets/img/favicon/favicon.ico') }}">

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/fonts/iconify-icons.css') }}">

	<!-- Core CSS -->
	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/node-waves/node-waves.css') }}">
	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/pickr/pickr-themes.css') }}">
	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/core.css') }}">
	<link rel="stylesheet" href="{{ asset('backend/assets/css/demo.css') }}">

	<!-- Vendors CSS -->
	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/apex-charts/apex-charts.css') }}">
	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/swiper/swiper.css') }}">

	<!-- Page CSS -->
	@stack('meta')

	<!-- Helpers -->
	<script src="{{ asset('backend/assets/vendor/js/helpers.js') }}"></script>
	<script src="{{ asset('backend/assets/js/config.js') }}"></script>
</head>

<body>
	<div class="layout-wrapper layout-content-navbar">
		<div class="layout-container">

			@include('back.partial.menu')

			<div class="layout-page">

				@include('back.partial.header')

				<div class="content-wrapper">
					<div class="container-xxl flex-grow-1 container-p-y">
						@yield('content')
					</div>

					@include('back.partial.footer')

					<div class="content-backdrop fade"></div>
				</div>
			</div>
		</div>

		<div class="layout-overlay layout-menu-toggle"></div>
		<div class="drag-target"></div>
	</div>

	<!-- Core JS -->
	<script src="{{ asset('backend/assets/vendor/libs/jquery/jquery.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/popper/popper.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/js/bootstrap.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/%40algolia/autocomplete-js.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/pickr/pickr.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/hammer/hammer.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/i18n/i18n.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/js/menu.js') }}"></script>

	<!-- Vendors JS -->
	<script src="{{ asset('backend/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
	<script src="{{ asset('backend/assets/vendor/libs/swiper/swiper.js') }}"></script>

	<!-- Main JS -->
	<script src="{{ asset('backend/assets/js/main.js') }}"></script>

	<!-- Page JS -->
	@stack('scripts')
</body>

</html>
