<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Alpine.js Collapse Plugin -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col bg-gradient-to-br from-gray-50 to-gray-100">
        
        <!-- Dynamic Navigation based on User Role -->
        @if(auth()->check())
            @if(auth()->user()->role === 'vendor')
                <!-- Vendor Navigation -->
                @include('layouts.vendor-navigation')
            @elseif(in_array(auth()->user()->role, ['staff', 'admin']))
                <!-- Staff/Admin Navigation -->
                @include('layouts.admin-sidebar')
            @else
                <!-- Default Navigation -->
                @include('layouts.navigation')
            @endif
        @else
            @include('layouts.navigation')
        @endif

        <!-- Page Heading -->
        @if(isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="transition-all duration-300 flex-1
            @if(auth()->check() && in_array(auth()->user()->role ?? '', ['admin', 'staff']))
                lg:ml-64
            @endif
        ">
            <div class="py-6">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </div>
        </main>

        <!-- Footer -->
        @if(auth()->check() && !in_array(auth()->user()->role, ['admin', 'staff']))
            @include('layouts.footer')
        @endif
    </div>

    <!-- Custom Scrollbar Style -->
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #dc2626, #000000);
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #b91c1c, #1f2937);
        }
    </style>
</body>
</html>