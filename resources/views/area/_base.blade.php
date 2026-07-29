<!DOCTYPE html>
<html lang="en">

	<head>

		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
		<title>{{ $web['title'] }}</title>
		<link type="image/x-icon" href="{{ asset('asset/cork/src/assets/img/logo2.png') }}" rel="icon" width="50px"/>
		<link type="text/css" href="{{ asset('asset/cork/layouts/modern-light-menu/css/light/loader.css') }}"
			rel="stylesheet" />
		<script src="{{ asset('asset/cork/layouts/modern-light-menu/loader.js') }}"></script>
		<link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
		<link type="text/css" href="{{ asset('asset/cork/src/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />
		<link type="text/css" href="{{ asset('asset/cork/layouts/modern-light-menu/css/light/plugins.css') }}"
			rel="stylesheet" />
		<link type="text/css" href="{{ asset('asset/cork/src/plugins/src/table/datatable/datatables.css') }}"
			rel="stylesheet">
		<link type="text/css" href="{{ asset('asset/cork/src/plugins/css/light/table/datatable/dt-global_style.css') }}"
			rel="stylesheet">
		<link type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css"
			rel="stylesheet">
		<link href="{{ asset('asset/fontawesome/css/all.min.css') }}" rel="stylesheet" />
		<link href="{{ asset('asset/fontawesome/css/fontawesome.min.css') }}" rel="stylesheet" />

		<link href="{{ asset('asset/select2/select2.min.css') }}" rel="stylesheet" />
		<link href="{{ asset('asset/select2/select2-bootstrap-5.min.css') }}" rel="stylesheet" />

		<link href="{{ asset('asset/cork/src/plugins/src/sweetalerts2/sweetalerts2.css') }}" rel="stylesheet">
		<link type="text/css" href="{{ asset('asset/cork/src/assets/css/light/components/modal.css') }}" rel="stylesheet" />
		<link href="{{ asset('asset/css/loading.css') }}" rel="stylesheet">

		@stack('head')
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<style>
			body.layout-px-spacing,
			.layout-px-spacing {
				min-height: calc(100vh - 155px) !important;
			}

			.has-error {
				border: 1px solid rgb(185, 74, 72) !important;
			}

			.item-name-text {
				font-size: 14px;
				margin: 0px;
			}

			.rounded {
				border-radius: 100%;
				width: 32px;
				/* Adjust size as needed */
				height: 32px;
			}

			.category-text {
				font-size: 12px;
				margin: 0px;
				color: grey;
			}

			.brand-text {
				font-size: 10px;
				margin: 0px;
				color: grey;
				font-weight: bold;
			}

			.tags-row {
				font-size: 10px;
				padding: 3px;
				margin-bottom: 1px;
				margin-right: 1px;
			}

			.image-item {
				height: 60px;
				width: 60px;
				border-radius: 100px;
			}

			.nav-logo .nav-item a img {
				width: 9rem !important;
				height: auto !important;
			}
			
			input[type=number]::-webkit-inner-spin-button,
			input[type=number]::-webkit-outer-spin-button {
				-webkit-appearance: none;
				margin: 0;
			}

			.input-harga-barang input {
				max-width: 60px;
			}

			body:before {
				display: none !important;
			}

			body {
				background-color: #0F56BF !important;
			}

			::-webkit-scrollbar {
				width: 6px;
				height: 6px;
			}

			::-webkit-scrollbar-track {
				background: #f1f1f1;
			}

			::-webkit-scrollbar-thumb {
				background: #938F8F;
				border-radius: 13px;
			}

			::-webkit-scrollbar-thumb:hover {
				background: #938F8F;
			}

			.header-container {
				max-width: 84% !important;
				margin-left: 2.2rem !important;
				border:#0F56BF !important;
			}
		</style>

	</head>

	<body class="layout-boxed">
		<!-- BEGIN LOADER -->
		<div id="load_screen">
			<div class="loader">
				<div class="loader-content">
					<div class="spinner-grow align-self-center"></div>
				</div>
			</div>
		</div>
		<!--  END LOADER -->

		<!--  BEGIN MAIN CONTAINER  -->
		<div class="main-container" id="container">
			<div class="header-container" style="background-color:  #f1f1f1 !important;">
				<header class="header navbar navbar-expand-sm expand-header">
					<a class="sidebarCollapse" href="javascript:void(0);">
						<svg class="feather feather-menu" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
							viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
							stroke-linejoin="round">
							<line x1="3" y1="12" x2="21" y2="12"></line>
							<line x1="3" y1="6" x2="21" y2="6"></line>
							<line x1="3" y1="18" x2="21" y2="18"></line>
						</svg>
					</a> 
<h5 class="text-muted my-0 ms-2">{{ $web['title'] }}</h5>
					
					<ul class="navbar-item ms-md-auto ms-0 flex-row">
						<li class="nav-item dropdown user-profile-dropdown order-lg-0 order-1">
							<a class="nav-link dropdown-toggle user" id="userProfileDropdown" data-bs-toggle="dropdown"
								href="javascript:void(0);" aria-haspopup="true" aria-expanded="false">
								<div class="avatar-container">
									<div class="avatar avatar-sm avatar-indicators avatar-online">
										<img class="rounded-circle" src="{{ asset(Auth::user()->image) }}" alt="avatar">
									</div>
								</div>
							</a>

							<div class="dropdown-menu position-absolute" aria-labelledby="userProfileDropdown">
								<div class="user-profile-section">
									<div class="media mx-auto">
										<div class="emoji me-2">
											&#x1F44B;
										</div>
										<div class="media-body">
											<h5>{{ Auth::user()->name }}</h5>
											<p>{{ Auth::user()->getRoleNames()[0] }}</p>
										</div>
									</div>
								</div>
								<div class="dropdown-item">
									<a href="{{ url('logout') }}">
										<svg class="feather feather-log-out" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
											viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
											stroke-linejoin="round">
											<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
											<polyline points="16 17 21 12 16 7"></polyline>
											<line x1="21" y1="12" x2="9" y2="12"></line>
										</svg> <span>Log Out</span>
									</a>
								</div>
							</div>

						</li>
					</ul>
				</header>
			</div>

			<div class="overlay"></div>
			<div class="search-overlay"></div>

			<!--  BEGIN SIDEBAR  -->
			@include('area._navbar')
			<!--  END SIDEBAR  -->

			<!--  BEGIN CONTENT AREA  -->
		    <div class="main-content" id="content">
				<div class="layout-px-spacing">
					<div class="container-fluid">
						<!-- CONTENT AREA -->
						<div class="row layout-top-spacing">
							<div class="col-12 pt-0">
								@yield('content')
							</div>
						</div>
						<!-- CONTENT AREA -->
					</div>
				</div>
			

			{{-- Modal image --}}
			<div class="modal fade" id="modal_image" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog"
				aria-labelledby="modal_imageLabel" aria-hidden="true" tabindex="-1">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal_editLabel"></h5>
							<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
								<svg class="feather feather-x" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
									height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
									stroke-linecap="round" stroke-linejoin="round">
									<line x1="18" y1="6" x2="6" y2="18"></line>
									<line x1="6" y1="6" x2="18" y2="18"></line>
								</svg>
							</button>
						</div>
						<div class="modal-body p-0">
							<img class="m-0 p-0" id="image_modal_image" style="width: 100%">
						</div>
					</div>
				</div>
			</div>
			{{-- modal image --}}
			{{-- Modal maintenance --}}
			<div class="modal fade" id="modal_maintenance" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog"
				aria-labelledby="modal_maintenanceLabel" aria-hidden="true" tabindex="-1">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="modal_editLabel"></h5>
							<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
								<svg class="feather feather-x" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
									height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
									stroke-linecap="round" stroke-linejoin="round">
									<line x1="18" y1="6" x2="6" y2="18"></line>
									<line x1="6" y1="6" x2="18" y2="18"></line>
								</svg>
							</button>
						</div>
						<div class="modal-body">
							<div class="text-center">
								<img src="{{ asset('img/maintenance.svg') }}" alt="" style="width: 70%">
								<h5 class="mt-2">Mohon maaf, fitur ini sedang dalam maintenance oleh tim developer</h5>
							</div>
						</div>
					</div>
				</div>
			</div>
			{{-- modal maintenance --}}

		</div>
		@include('include.blocking_ui')
		<script src="{{ asset('asset/cork/src/plugins/src/global/vendors.min.js') }}"></script>
		<script src="{{ asset('asset/cork/src/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<script src="{{ asset('asset/cork/src/plugins/src/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
		<script src="{{ asset('asset/cork/src/plugins/src/mousetrap/mousetrap.min.js') }}"></script>
		<script src="{{ asset('asset/cork/src/plugins/src/waves/waves.min.js') }}"></script>
		<script src="{{ asset('asset/cork/layouts/modern-light-menu/app.js') }}"></script>
		<script src="{{ asset('asset/cork/src/assets/js/custom.js') }}"></script>
		<script src="{{ asset('asset/cork/src/plugins/src/table/datatable/datatables.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
		<script src="{{ asset('asset/cork/src/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
		<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js">
		</script>
		<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js">
		</script>
		<script src="{{ asset('asset/select2/select2.min.js') }}"></script>

		<script>
			window.onload = function() {
				var isAuthenticated = {{ Auth::check() ? 'true' : 'false' }};
				if (!isAuthenticated) {
					window.location.href = '/login';
				}
			};
		</script>
		<script src="{{ asset('js/main.js') }}"></script>
		@stack('js')
		@if (session('error'))
			<script>
				swal.fire({
					icon: "error",
					title: 'Gagal !',
					text: "{{ session('error') }}",
					showConfirmButton: true,
					timer: 900
				});
			</script>
		@endif
	</body>

</html>
