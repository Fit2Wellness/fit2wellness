<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="author" content="Chitrakoot Web" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="keywords" content="Nutrition Health, Fitness and Diet" />
    <meta name="description" content="Lifestyle - Nutrition Health, Fitness and Diet" />
    <title>@yield('title', 'Laravel App')</title>
    <!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('public/img/logos/favicon.png') }}" />
	<link rel="apple-touch-icon" href="{{ asset('public/img/logos/apple-touch-icon-57x57.png') }}" />
	<link rel="apple-touch-icon" sizes="72x72" href="{{ asset('public/img/logos/apple-touch-icon-72x72.png') }}" />
	<link rel="apple-touch-icon" sizes="114x114" href="{{ asset('public/img/logos/apple-touch-icon-114x114.png') }}" />

	<!-- Plugins -->
	<link rel="stylesheet" href="{{ asset('public/css/plugins.css') }}">

	<!-- Quform CSS -->
	<link rel="stylesheet" href="{{ asset('public/quform/css/base.css') }}">

	<!-- Theme Core CSS -->
	<link rel="stylesheet" href="{{ asset('public/css/styles.css') }}">
</head>
<body>

    @include('layouts.header')  <!-- Header Section -->
    @include('layouts.menu')    <!-- Navigation Menu -->

    <!-- MAIN WRAPPER
    ================================================== -->
    <div class="main-wrapper">
        @yield('content')  <!-- Dynamic Content Area -->
    </div>

    @include('layouts.footer')  <!-- Footer Section -->
    @include('layouts.scripts') <!-- Scripts Section -->

</body>
</html>