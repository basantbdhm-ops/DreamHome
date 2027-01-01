@extends('layouts.app')

@section('title', 'Book a Site Visit | Dreame Homes')
@section('meta_description', 'Schedule a convenient site visit with Dreame Homes and explore our premium residential projects.')

@section('content')
    <section class="relative isolate overflow-hidden bg-[#0b1f3a] text-white">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1800&q=85"
             alt=""
             class="absolute inset-0 h-full w-full object-cover opacity-25"
             fetchpriority="high">
        <div class="absolute inset-0 bg-gradient-to-r from-[#071729]/95 via-[#071729]/85 to-[#071729]/45"></div>

        <div class="relative mx-auto grid max-w-[1440px] gap-10 px-4 py-14 sm:px-6 sm:py-16 lg:grid-cols-[0.72fr_1.28fr] lg:items-center lg:px-8 lg:py-20">
            <div class="max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#e0c276]">Experience it in person</p>
                <h1 class="mt-4 text-4xl font-black leading-tight sm:text-5xl lg:text-6xl">Book your private site visit</h1>
                <p class="mt-5 text-base leading-7 text-white/80 sm:text-lg">Choose a convenient time. Our property advisor will guide you through the project, homes and amenities.</p>

                <div class="mt-8 space-y-5">
                    <div class="flex items-start gap-4">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-[#d6b35f]/50 text-[#e0c276]">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.63 2.63a2 2 0 0 1-.45 2.11L8 9.75a16 16 0 0 0 6 6l1.29-1.29a2 2 0 0 1 2.11-.45c.85.3 1.73.51 2.63.63A2 2 0 0 1 22 16.92Z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-white/55">Call our team</p>
                            <a href="{{ config('site.brand.phone_href') }}" class="mt-1 block font-black text-[#e0c276]">{{ config('site.brand.phone') }}</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-[#d6b35f]/50 text-[#e0c276]">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-white/55">Sales office</p>
                            <p class="mt-1 max-w-xs font-bold leading-6 text-white/90">Whitefield, Bengaluru, Karnataka</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('projects') }}" class="mt-9 inline-flex h-12 items-center gap-2 rounded-md border border-white/30 px-5 text-sm font-extrabold text-white transition hover:bg-white/10">
                    Explore projects
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="rounded-lg bg-white p-5 text-slate-900 shadow-2xl sm:p-8">
                <div class="mb-6">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a17b29]">Schedule a visit</p>
                    <h2 class="mt-2 text-2xl font-black text-[#0b1f3a] sm:text-3xl">Tell us about your visit</h2>
                </div>
                <livewire:site-visit-form />
            </div>
        </div>
    </section>
@endsection
