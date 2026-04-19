<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="author" content="@yield('author', 'Fit2Wellness')" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="google-site-verification" content="googleb36725297da3b72b" />
    <meta name="keywords" content="@yield('keywords', 'nutrition, wellness, diet, fitness, meal plans, health, weight loss, personalized nutrition, Coimbatore')" />
    <meta name="description" content="@yield('description', 'Fit2Wellness is a nutrition and wellness center established in 2025, offering personalized nutrition plans, fitness guidance, and healthy lifestyle support for optimal health.')" />
    <meta property="og:title" content="@yield('og_title', 'Fit2Wellness - Nutrition and Wellness Center')" />
    <meta property="og:description" content="@yield('og_description', 'Discover personalized nutrition and wellness services at Fit2Wellness, established in 2025.')" />
    <meta property="og:image" content="@yield('og_image', asset('public/img/logos/logo.png'))" />
    <meta property="og:url" content="@yield('og_url', url()->current())" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')" />
    <meta name="twitter:title" content="@yield('twitter_title', 'Fit2Wellness - Nutrition and Wellness Center')" />
    <meta name="twitter:description" content="@yield('twitter_description', 'Personalized nutrition and wellness services for a healthier life.')" />
    <meta name="twitter:image" content="@yield('twitter_image', asset('public/img/logos/logo.png'))" />
    <link rel="canonical" href="@yield('canonical', url()->current())" />
    <title>@yield('title', 'Fit2Wellness - Nutrition and Wellness Center')</title>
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
    <style>
        .grecaptcha-badge {
            visibility: hidden !important;
        }
    </style>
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