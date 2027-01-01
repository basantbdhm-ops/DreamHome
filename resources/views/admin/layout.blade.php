<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Dreame Homes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        <aside class="fixed inset-y-0 left-0 z-50 w-[260px] -translate-x-full bg-[#0b1f3a] text-white transition lg:static lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex h-20 items-center border-b border-white/10 px-6">
                <a href="{{ route('admin.dashboard') }}" class="font-black tracking-[0.16em] text-[#e0c276]">DREAME <span class="text-xs text-white/60">ADMIN</span></a>
            </div>
            <nav class="space-y-1 p-4" aria-label="Admin navigation">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-[#e0c276]' : 'text-white/75 hover:bg-white/5 hover:text-white' }} flex h-11 items-center rounded-md px-4 text-sm font-bold">Dashboard</a>
                <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'bg-white/10 text-[#e0c276]' : 'text-white/75 hover:bg-white/5 hover:text-white' }} flex h-11 items-center rounded-md px-4 text-sm font-bold">Website content</a>
                <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'bg-white/10 text-[#e0c276]' : 'text-white/75 hover:bg-white/5 hover:text-white' }} flex h-11 items-center rounded-md px-4 text-sm font-bold">Projects</a>
                <a href="{{ route('admin.leads.visits') }}" class="{{ request()->routeIs('admin.leads.visits') ? 'bg-white/10 text-[#e0c276]' : 'text-white/75 hover:bg-white/5 hover:text-white' }} flex h-11 items-center rounded-md px-4 text-sm font-bold">Site visit leads</a>
                <a href="{{ route('admin.leads.newsletters') }}" class="{{ request()->routeIs('admin.leads.newsletters') ? 'bg-white/10 text-[#e0c276]' : 'text-white/75 hover:bg-white/5 hover:text-white' }} flex h-11 items-center rounded-md px-4 text-sm font-bold">Newsletter leads</a>
            </nav>
            <div class="absolute bottom-0 w-full border-t border-white/10 p-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="h-11 w-full rounded-md border border-white/20 text-sm font-bold text-white/75 hover:bg-white/5">Sign out</button>
                </form>
            </div>
        </aside>

        <div class="min-w-0">
            <header class="sticky top-0 z-40 flex h-20 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="grid h-10 w-10 place-items-center rounded-md border border-slate-200 lg:hidden" aria-label="Toggle admin menu">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <p class="text-sm font-bold text-slate-500">@yield('title', 'Admin')</p>
                <a href="{{ route('home') }}" target="_blank" class="text-sm font-bold text-[#0b1f3a]">View website ↗</a>
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800" role="status">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
