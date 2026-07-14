<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Renuka Hydraulics</title>
		<!-- Google Font: Source Sans Pro -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
		<!-- Font Awesome -->
		<link rel="stylesheet" href="{{ asset('assets/plugins/login-plugins/fontawesome-free/css/all.min.css') }}">
		<!-- Theme style -->
		<link rel="stylesheet" href="{{ asset('assets/css/login-css/adminlte.min.css') }}">
		<link rel="stylesheet" href="{{ asset('assets/css/login-css/custom.css') }}">
	</head>
	<body class="hold-transition login-page" style="position: relative; margin: 0; height: 100vh; overflow: hidden; background-image: url('{{ asset('assets/imgs/login-bg.jp') }}'); background-size: cover; background-position: center center; background: rgb(68 114 196);">

		<!-- Black overlay div below the body content -->
		{{-- <div class="black-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.8); z-index: 0;"></div> --}}

    @yield('content')
    <!-- jQuery -->
		<script src="{{ asset('assets/plugins/login-plugins/jquery/jquery.min.js') }}"></script>
		<!-- Bootstrap 4 -->
		<script src="{{ asset('assets/plugins/login-plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<!-- AdminLTE App -->
		<script src="{{ asset('assets/js/login-js/adminlte.min.js') }}"></script>
		<!-- AdminLTE for demo purposes -->
		<script src="{{ asset('assets/js/login-js/demo.js') }}"></script>
</body>
</html>
