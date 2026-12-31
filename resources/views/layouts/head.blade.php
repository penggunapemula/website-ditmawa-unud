<meta charset="utf-8">
<script>document.documentElement.classList.add('js')</script>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0B1680">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Beranda') | Ditmawa Universitas Udayana</title>
<meta name="description" content="@yield('description', $site->site_description)">
<meta property="og:title" content="@yield('title', $site->site_name) | Universitas Udayana">
<meta property="og:description" content="@yield('description', $site->site_description)">
<meta property="og:image" content="{{ asset('images/og.png') }}">
<meta property="og:type" content="website">
<link rel="icon" href="{{ asset('images/icon-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/plus-jakarta-sans/files/plus-jakarta-sans-latin-wght-normal.woff2') }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
