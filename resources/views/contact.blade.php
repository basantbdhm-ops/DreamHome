@extends('layouts.app')

@section('title', 'Contact Us | Dreame Homes')
@section('meta_description', 'Contact Dreame Homes to book a site visit or enquire about premium residential projects.')

@section('content')
    <x-page-hero
        eyebrow="Talk to us"
        title="Let’s find your next address"
        description="Our team is here to answer your questions and arrange a convenient site visit."
        image="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1800&q=85"
    />

    <section class="py-16 sm:py-20" aria-labelledby="contact-heading">
        <div class="mx-auto grid max-w-[1440px] gap-10 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#a17b29]">Get in touch</p>
                <h2 id="contact-heading" class="mt-3 text-3xl font-black text-[#0b1f3a] sm:text-4xl">We’re happy to help</h2>

                <dl class="mt-8 space-y-6">
                    <div class="border-b border-slate-200 pb-6">
                        <dt class="text-sm font-bold text-slate-500">Call us</dt>
                        <dd class="mt-2"><a href="{{ config('site.brand.phone_href') }}" class="text-lg font-black text-[#0b1f3a]">{{ config('site.brand.phone') }}</a></dd>
                    </div>
                    <div class="border-b border-slate-200 pb-6">
                        <dt class="text-sm font-bold text-slate-500">Email us</dt>
                        <dd class="mt-2"><a href="mailto:hello@dreamehomes.in" class="text-lg font-black text-[#0b1f3a]">hello@dreamehomes.in</a></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-bold text-slate-500">Sales office</dt>
                        <dd class="mt-2 max-w-sm font-bold leading-7 text-[#0b1f3a]">No. 18, Outer Ring Road, Whitefield, Bengaluru, Karnataka 560066</dd>
                    </div>
                </dl>
            </div>

            <form class="rounded-lg border border-slate-200 bg-[#f7f8fa] p-6 sm:p-8" action="#" method="post">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="text-sm font-bold text-[#0b1f3a]">Name</label>
                        <input id="name" name="name" type="text" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                    </div>
                    <div>
                        <label for="phone" class="text-sm font-bold text-[#0b1f3a]">Mobile</label>
                        <input id="phone" name="phone" type="tel" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                    </div>
                </div>
                <div class="mt-5">
                    <label for="email" class="text-sm font-bold text-[#0b1f3a]">Email</label>
                    <input id="email" name="email" type="email" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                </div>
                <div class="mt-5">
                    <label for="message" class="text-sm font-bold text-[#0b1f3a]">How can we help?</label>
                    <textarea id="message" name="message" rows="5" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30"></textarea>
                </div>
                <label class="mt-5 flex items-start gap-3 text-sm leading-6 text-slate-600">
                    <input type="checkbox" name="marketing_consent" class="mt-1 h-4 w-4 rounded border-slate-300">
                    <span>I agree to receive marketing updates. Read our <a href="#" class="font-bold text-[#0b1f3a] underline">privacy policy</a>.</span>
                </label>
                <button type="button" class="mt-6 h-12 w-full rounded-md bg-[#d6b35f] text-sm font-extrabold text-[#0b1f3a] hover:bg-[#ecc978]">Send enquiry</button>
            </form>
        </div>
    </section>

    <section class="h-[360px] bg-slate-200" aria-label="Map location">
        <iframe title="Dreame Homes sales office map" src="https://www.openstreetmap.org/export/embed.html?bbox=77.6942%2C12.9531%2C77.7742%2C13.0131&amp;layer=mapnik" class="h-full w-full border-0" loading="lazy"></iframe>
    </section>
@endsection
