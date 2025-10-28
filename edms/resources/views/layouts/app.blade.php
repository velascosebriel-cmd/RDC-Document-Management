<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false }" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'edms')</title>

    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="flex h-full">
    
    {{-- Sidebar --}}
    @include('layouts.sidebar')

    <div class="flex-1 flex flex-col min-h-screen">
        
        {{-- Header --}}
        @include('layouts.header')

        {{-- Page Content --}}
        <main class="p-1 sm:p-2 flex-1 bg-gray-50">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('layouts.footer')

    </div>

    @stack('scripts')
</body>

</html>