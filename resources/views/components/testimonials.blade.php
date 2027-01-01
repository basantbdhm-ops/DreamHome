@props(['testimonials' => config('site.testimonials')])

<section class="bg-[#f7f8fa] py-16 sm:py-20" aria-labelledby="testimonials-heading">
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#a17b29]">Customer stories</p>
            <h2 id="testimonials-heading" class="mt-3 text-3xl font-black text-[#0b1f3a] sm:text-4xl">Homebuyers trust our journey</h2>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach($testimonials as $testimonial)
                <figure class="rounded-lg border border-slate-200 bg-white p-7 shadow-sm">
                    <div class="flex gap-1 text-[#c69a45]" aria-label="5 out of 5 stars">
                        @for($star = 1; $star <= 5; $star++)
                            <svg aria-hidden="true" viewBox="0 0 20 20" class="h-4 w-4 fill-current">
                                <path d="m10 1.5 2.6 5.3 5.9.8-4.2 4.1 1 5.8-5.3-2.8-5.3 2.8 1-5.8-4.2-4.1 5.9-.8L10 1.5Z"/>
                            </svg>
                        @endfor
                    </div>
                    <blockquote class="mt-5 text-base leading-7 text-slate-700">“{{ $testimonial['quote'] }}”</blockquote>
                    <figcaption class="mt-7 flex items-center gap-3 border-t border-slate-100 pt-5">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-[#0b1f3a] text-sm font-black text-[#e0c276]" aria-hidden="true">
                            {{ $testimonial['initials'] }}
                        </span>
                        <span>
                            <span class="block font-black text-[#0b1f3a]">{{ $testimonial['name'] }}</span>
                            <span class="mt-1 block text-xs text-slate-500">{{ $testimonial['detail'] }}</span>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
