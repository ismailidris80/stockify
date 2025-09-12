<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="#">
    <meta name="author" content="#">
    <meta name="generator" content="Laravel">

    <title>Dashboard - @yield('title', 'Aplikasi')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="canonical" href="{{ request()->fullUrl() }}">

    @if(isset($page->params['robots']))
        <meta name="robots" content="{{ $page->params['robots'] }}">
    @endif

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="icon" type="image/png" href="/favicon.ico">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <!-- Meta Sosial -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@">
    <meta name="twitter:creator" content="@">
    <meta name="twitter:title" content="title">
    <meta name="twitter:description" content="description">
    <meta name="twitter:image" content="#">
    <meta property="og:url" content="#">
    <meta property="og:title" content="title">
    <meta property="og:description" content="description">
    <meta property="og:type" content="website">
    <meta property="og:image" content="#">
    <meta property="og:image:type" content="image/png">

    <!-- Dark Mode Script -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' ||
            (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
@php
    $whiteBg = isset($params['white_bg']) && $params['white_bg'];
@endphp
<body class="{{ $whiteBg ? 'bg-white' : 'bg-gradient-to-br from-primary-50 to-secondary-50' }}">
    
    <!-- Navbar -->
    <x-navbar-dashboard/>

    <div class="flex pt-16 overflow-hidden bg-gradient-to-br from-primary-50 to-secondary-50">
        
        <!-- Sidebar -->
        <x-sidebar.admin-sidebar/>  

        <!-- Konten Utama -->
        <div id="main-content" class="relative w-full h-full overflow-y-auto bg-gradient-to-br from-primary-50 to-secondary-50 lg:ml-64">
            
            <main class="p-6">
                <div class="p-6 bg-white border border-primary-200 rounded-xl shadow-sm min-h-[500px]">
                    
                    <!-- Header dengan tombol di kanan -->
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-primary-800">@yield('title', 'Dashboard Admin')</h2>
                        @hasSection('action-button')
                            @yield('action-button')
                        @else
                            <a href="{{ route('barang.create') }}"
                               class="px-4 py-2 bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105">
                               + Tambah Barang
                            </a>
                        @endif
                    </div>

                    <!-- Section Konten Dinamis -->
                    <div class="bg-white rounded-lg">
                        @yield('content')
                    </div>

                </div>
            </main>

        </div>
    </div>

    <!-- Script -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.2/datepicker.min.js"></script>
</body>
</html>
