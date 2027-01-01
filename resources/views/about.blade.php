@extends('layouts.app')

@section('title', 'About Us | Dreame Homes')
@section('meta_description', 'Learn about Dreame Homes, our values and our commitment to quality residential developments.')

@section('content')
    <x-page-hero
        eyebrow="About Dreame Homes"
        title="Building trust, one home at a time"
        description="A customer-first real estate developer creating thoughtfully planned homes across Bengaluru."
        image="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1800&q=85"
    />

    <section class="py-16 sm:py-20" aria-labelledby="story-heading">
        <div class="mx-auto grid max-w-[1440px] gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#a17b29]">Our story</p>
                <h2 id="story-heading" class="mt-3 max-w-xl text-3xl font-black leading-tight text-[#0b1f3a] sm:text-5xl">We build more than residences. We build confidence.</h2>
                <div class="mt-6 space-y-4 text-base leading-7 text-slate-600">
                    <p>Dreame Homes brings together thoughtful design, dependable construction and transparent customer service. Our projects are shaped around how people live, work and grow.</p>
                    <p>From the first conversation to handover and after-sales support, we aim to make the homebuying journey clear, respectful and reassuring.</p>
                </div>
            </div>
            <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=85" alt="Modern Dreame Homes office and meeting area" class="h-[420px] w-full rounded-lg object-cover shadow-xl" loading="lazy">
        </div>
    </section>

    <section class="bg-[#0b1f3a] py-16 text-white" aria-label="Company highlights">
        <div class="mx-auto grid max-w-[1440px] grid-cols-2 gap-8 px-4 text-center sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach([
                ['12+', 'Years of experience'],
                ['18', 'Landmarks delivered'],
                ['4,500+', 'Happy families'],
                ['7', 'Active communities'],
            ] as [$value, $label])
                <div>
                    <p class="text-3xl font-black text-[#e0c276] sm:text-5xl">{{ $value }}</p>
                    <p class="mt-2 text-sm text-white/75">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16 sm:py-20" aria-labelledby="values-heading">
        <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
            <h2 id="values-heading" class="text-center text-3xl font-black text-[#0b1f3a] sm:text-4xl">What guides us</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach([
                    ['01', 'Quality', 'Reliable materials, rigorous checks and attention to detail in every stage.'],
                    ['02', 'Transparency', 'Clear information, responsible communication and no hidden surprises.'],
                    ['03', 'Community', 'Homes designed for connection, convenience and a better everyday life.'],
                ] as [$number, $title, $text])
                    <article class="rounded-lg border border-slate-200 p-7">
                        <span class="text-sm font-black text-[#b18a3d]">{{ $number }}</span>
                        <h3 class="mt-5 text-xl font-black text-[#0b1f3a]">{{ $title }}</h3>
                        <p class="mt-3 leading-7 text-slate-600">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
