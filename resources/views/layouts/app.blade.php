<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1f3a">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Dreame Homes'))</title>
    <meta name="description" content="@yield('meta_description', 'Discover premium flats and residential projects by Dreame Homes across Bengaluru.')">

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-900 antialiased">
    <a href="#main-content"
       class="fixed left-3 top-3 z-[100] -translate-y-24 rounded-md bg-white px-4 py-3 text-sm font-bold text-[#0b1f3a] shadow-lg transition focus:translate-y-0">
        Skip to main content
    </a>

    <x-header />

    <main id="main-content">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>
