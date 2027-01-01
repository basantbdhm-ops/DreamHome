@props(['slides' => config('site.hero_slides')])

@php
    $heroSettings = \App\Models\SiteSetting::whereIn('key', [
        'hero_heading',
        'hero_description',
        'hero_location',
        'hero_image',
    ])->pluck('value', 'key')->all();

    $slides = collect($slides)->map(function ($slide, $index) use ($heroSettings) {
        if ($index === 0) {
            $slide['headline'] = $heroSettings['hero_heading'] ?? $slide['headline'];
            $slide['description'] = $heroSettings['hero_description'] ?? $slide['description'];
            $slide['location'] = $heroSettings['hero_location'] ?? $slide['location'];
            $slide['image'] = ! empty($heroSettings['hero_image'])
                ? $heroSettings['hero_image']
                : $slide['image'];
        }

        return $slide;
    })->all();
@endphp

<section
    x-data="{
        active: 0,
        slides: {{ Illuminate\Support\Js::from($slides) }},
        timer: null,
        touchStartX: 0,
        touchEndX: 0,
        next() { this.active = (this.active + 1) % this.slides.length },
        previous() { this.active = (this.active - 1 + this.slides.length) % this.slides.length },
        go(index) { this.active = index },
        stop() { clearInterval(this.timer) },
        start() { this.timer = setInterval(() => this.next(), 7000) },
        handleTouchStart(event) { this.touchStartX = event.changedTouches[0].screenX },
        handleTouchEnd(event) {
            this.touchEndX = event.changedTouches[0].screenX
            const distance = this.touchEndX - this.touchStartX
            if (Math.abs(distance) < 50) return
            distance < 0 ? this.next() : this.previous()
            this.stop()
            this.start()
        }
    }"
    x-init="start()"
    @mouseenter="stop()"
    @mouseleave="start()"
    @touchstart.passive="handleTouchStart"
    @touchend.passive="handleTouchEnd"
    class="relative isolate h-[560px] touch-pan-y overflow-hidden bg-[#0b1f3a] text-white sm:h-[620px] lg:h-[680px]"
    aria-label="Featured homes"
>
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="active === index"
             x-transition.opacity.duration.700ms
             class="absolute inset-0"
             :aria-hidden="active === index ? 'false' : 'true'">
            <img :src="slide.image"
                 :alt="slide.alt"
                 class="absolute inset-0 h-full w-full object-cover"
                 :fetchpriority="index === 0 ? 'high' : 'low'"
                 decoding="async">
            <div class="absolute inset-0 bg-gradient-to-r from-[#071729]/95 via-[#071729]/75 to-[#071729]/20"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#071729]/70 via-transparent to-transparent"></div>
        </div>
    </template>

    <div class="relative z-10 mx-auto h-full max-w-[1440px] px-4 py-16 sm:px-6 lg:px-8">
        <div class="relative h-full max-w-3xl">
            <template x-for="(slide, index) in slides" :key="'copy-' + index">
                <div x-show="active === index"
                     x-cloak
                     x-transition.opacity.duration.500ms
                     class="absolute inset-0 flex flex-col justify-center">
                    <p class="mb-5 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.22em] text-[#e0c276] sm:text-sm">
                        <span class="h-px w-9 bg-[#e0c276]" aria-hidden="true"></span>
                        <span x-text="slide.eyebrow"></span>
                    </p>
                    <h1 class="max-w-3xl text-4xl font-black leading-[1.05] tracking-tight text-white sm:text-6xl lg:text-[72px]"
                        x-text="slide.headline"></h1>
                    <p class="mt-6 max-w-2xl text-base leading-7 text-white/85 sm:text-lg sm:leading-8"
                       x-text="slide.description"></p>
                    <div class="mt-8 flex items-center gap-2 text-sm font-semibold text-white/90">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5 text-[#e0c276]" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        <span x-text="slide.location"></span>
                    </div>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('site.visit') }}"
                           class="inline-flex h-14 items-center justify-center rounded-md bg-[#d6b35f] px-7 text-sm font-extrabold text-[#0b1f3a] shadow-xl shadow-black/10 transition hover:bg-[#ecc978] focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-[#0b1f3a]">
                            Book site visit
                        </a>
                        <a href="{{ route('projects') }}"
                           class="inline-flex h-14 items-center justify-center rounded-md border border-white/35 bg-white/5 px-7 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white">
                            Explore projects
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="absolute bottom-6 left-4 z-20 flex items-center gap-2 sm:bottom-8 sm:left-6 lg:left-8">
        <button type="button"
                @click="previous(); stop(); start()"
                class="grid h-11 w-11 place-items-center rounded-full border border-white/30 bg-[#0b1f3a]/40 text-white backdrop-blur transition hover:bg-white hover:text-[#0b1f3a]"
                aria-label="Previous slide">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>
        <button type="button"
                @click="next(); stop(); start()"
                class="grid h-11 w-11 place-items-center rounded-full border border-white/30 bg-[#0b1f3a]/40 text-white backdrop-blur transition hover:bg-white hover:text-[#0b1f3a]"
                aria-label="Next slide">
            <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </button>
    </div>

    <div class="absolute bottom-8 right-4 z-20 flex items-center gap-2 sm:right-6 lg:right-8" aria-label="Choose slide">
        <template x-for="(slide, index) in slides" :key="'dot-' + index">
            <button type="button"
                    @click="go(index); stop(); start()"
                    class="h-1.5 rounded-full transition-all"
                    :class="active === index ? 'w-10 bg-[#d6b35f]' : 'w-4 bg-white/50 hover:bg-white'"
                    :aria-label="'Go to slide ' + (index + 1)"
                    :aria-current="active === index ? 'true' : 'false'"></button>
        </template>
    </div>
</section>
