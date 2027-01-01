@php
    $headerSettings = \App\Models\SiteSetting::whereIn('key', ['brand_name', 'brand_phone'])->pluck('value', 'key')->all();
    $brandName = $headerSettings['brand_name'] ?? config('site.brand.name');
    $brandPhone = $headerSettings['brand_phone'] ?? config('site.brand.phone');
    $brandPhoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', $brandPhone);
@endphp

<header
    x-data="{ open: false }"
    class="sticky top-0 z-50 border-b border-white/10 bg-[#0b1f3a]/95 text-white shadow-sm backdrop-blur"
>
    <div class="mx-auto flex h-20 max-w-[1440px] items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="{{ $brandName }} home">
            <span class="grid h-11 w-11 place-items-center rounded-full border border-[#d6b35f]/80 bg-[#d6b35f] text-[#0b1f3a]">
                <svg aria-hidden="true" viewBox="0 0 48 48" class="h-7 w-7 fill-current">
                    <path d="M24 6 7 19v23h12V29h10v13h12V19L24 6Zm0 8.2 11 8.5V34h-3V25H16v9h-3V22.7l11-8.5Z"/>
                </svg>
            </span>
            <span>
                <span class="block text-lg font-black leading-none tracking-[0.18em]">{{ config('site.brand.short_name') }}</span>
                <span class="mt-1 block text-[10px] uppercase tracking-[0.32em] text-[#d6b35f]">Homes</span>
            </span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary navigation">
            <a href="{{ route('home') }}" @class(['text-sm font-semibold transition', 'text-[#d6b35f]' => request()->routeIs('home'), 'text-white/85 hover:text-[#d6b35f]' => ! request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <a href="{{ route('projects') }}" @class(['text-sm font-semibold transition', 'text-[#d6b35f]' => request()->routeIs('projects'), 'text-white/85 hover:text-[#d6b35f]' => ! request()->routeIs('projects')]) @if(request()->routeIs('projects')) aria-current="page" @endif>Projects</a>
            <a href="{{ route('about') }}" @class(['text-sm font-semibold transition', 'text-[#d6b35f]' => request()->routeIs('about'), 'text-white/85 hover:text-[#d6b35f]' => ! request()->routeIs('about')]) @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
            <a href="{{ route('blog') }}" @class(['text-sm font-semibold transition', 'text-[#d6b35f]' => request()->routeIs('blog'), 'text-white/85 hover:text-[#d6b35f]' => ! request()->routeIs('blog')]) @if(request()->routeIs('blog')) aria-current="page" @endif>Blog</a>
            <a href="{{ route('contact') }}" @class(['text-sm font-semibold transition', 'text-[#d6b35f]' => request()->routeIs('contact'), 'text-white/85 hover:text-[#d6b35f]' => ! request()->routeIs('contact')]) @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ $brandPhoneHref }}"
               class="inline-flex h-12 items-center gap-2 rounded-md bg-[#d6b35f] px-5 text-sm font-extrabold text-[#0b1f3a] transition hover:bg-[#ecc978] focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#0b1f3a]">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 fill-current">
                    <path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.2 1.3.4 2.7.7 4.1.7.7 0 1.3.6 1.3 1.3V21c0 .7-.6 1.3-1.3 1.3C10.2 22.3 1.7 13.8 1.7 3.3c0-.7.6-1.3 1.3-1.3H7c.7 0 1.3.6 1.3 1.3 0 1.4.2 2.8.7 4.1.1.4.1.9-.2 1.2l-2.2 2.2Z"/>
                </svg>
                {{ $brandPhone }}
            </a>
        </div>

        <button type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-menu"
                aria-label="Toggle navigation menu"
                class="grid h-11 w-11 place-items-center rounded-md border border-white/20 lg:hidden">
            <svg x-show="!open" aria-hidden="true" viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
            <svg x-show="open" x-cloak aria-hidden="true" viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    <nav x-show="open"
         x-cloak
         x-transition
         id="mobile-menu"
         class="border-t border-white/10 bg-[#0b1f3a] px-4 pb-5 lg:hidden"
         aria-label="Mobile navigation">
        <div class="mx-auto max-w-[1440px] space-y-1 pt-3">
            <a href="{{ route('home') }}" @click="open = false" @class(['block rounded-md px-3 py-3 text-sm font-semibold', 'bg-white/5 text-[#d6b35f]' => request()->routeIs('home'), 'text-white/85 hover:bg-white/5' => ! request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <a href="{{ route('projects') }}" @click="open = false" @class(['block rounded-md px-3 py-3 text-sm font-semibold', 'bg-white/5 text-[#d6b35f]' => request()->routeIs('projects'), 'text-white/85 hover:bg-white/5' => ! request()->routeIs('projects')]) @if(request()->routeIs('projects')) aria-current="page" @endif>Projects</a>
            <a href="{{ route('about') }}" @click="open = false" @class(['block rounded-md px-3 py-3 text-sm font-semibold', 'bg-white/5 text-[#d6b35f]' => request()->routeIs('about'), 'text-white/85 hover:bg-white/5' => ! request()->routeIs('about')]) @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
            <a href="{{ route('blog') }}" @click="open = false" @class(['block rounded-md px-3 py-3 text-sm font-semibold', 'bg-white/5 text-[#d6b35f]' => request()->routeIs('blog'), 'text-white/85 hover:bg-white/5' => ! request()->routeIs('blog')]) @if(request()->routeIs('blog')) aria-current="page" @endif>Blog</a>
            <a href="{{ route('contact') }}" @click="open = false" @class(['block rounded-md px-3 py-3 text-sm font-semibold', 'bg-white/5 text-[#d6b35f]' => request()->routeIs('contact'), 'text-white/85 hover:bg-white/5' => ! request()->routeIs('contact')]) @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
            <a href="{{ $brandPhoneHref }}"
               class="mt-3 flex h-12 items-center justify-center gap-2 rounded-md bg-[#d6b35f] px-5 text-sm font-extrabold text-[#0b1f3a]">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 fill-current">
                    <path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.2 1.3.4 2.7.7 4.1.7.7 0 1.3.6 1.3 1.3V21c0 .7-.6 1.3-1.3 1.3C10.2 22.3 1.7 13.8 1.7 3.3c0-.7.6-1.3 1.3-1.3H7c.7 0 1.3.6 1.3 1.3 0 1.4.2 2.8.7 4.1.1.4.1.9-.2 1.2l-2.2 2.2Z"/>
                </svg>
                Call {{ $brandPhone }}
            </a>
        </div>
    </nav>
</header>
