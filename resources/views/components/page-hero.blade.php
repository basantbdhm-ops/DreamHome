@props(['title', 'eyebrow', 'description', 'image'])

<section class="relative isolate min-h-[360px] overflow-hidden bg-[#0b1f3a] text-white sm:min-h-[420px]">
    <img src="{{ $image }}" alt="" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">
    <div class="absolute inset-0 bg-[#071729]/80"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#071729]/60 to-transparent"></div>

    <div class="relative mx-auto flex min-h-[360px] max-w-[1440px] items-end px-4 py-14 sm:min-h-[420px] sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="mb-4 text-xs font-bold uppercase tracking-[0.24em] text-[#e0c276] sm:text-sm">{{ $eyebrow }}</p>
            <h1 class="text-4xl font-black leading-tight tracking-tight sm:text-6xl">{{ $title }}</h1>
            @if($description)
                <p class="mt-5 max-w-2xl text-base leading-7 text-white/85 sm:text-lg">{{ $description }}</p>
            @endif
        </div>
    </div>
</section>
