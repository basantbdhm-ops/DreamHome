@extends('layouts.app')

@section('title', 'Journal | Dreame Homes')
@section('meta_description', 'Read Dreame Homes articles about property buying, market trends and modern home living.')

@section('content')
    <x-page-hero
        eyebrow="Dreame journal"
        title="Ideas for a better life at home"
        description="Property guidance, market perspectives and thoughtful advice for confident decisions."
        image="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1800&q=85"
    />

    <section class="py-16 sm:py-20" aria-labelledby="blog-heading">
        <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#a17b29]">Latest stories</p>
                    <h2 id="blog-heading" class="mt-3 text-3xl font-black text-[#0b1f3a] sm:text-4xl">From the journal</h2>
                </div>
            </div>

            <div class="mt-10 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                @foreach(config('site.blog_posts') as $post)
                    <article class="group overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <img src="{{ $post['image'] }}" alt="" class="h-56 w-full object-cover transition duration-500 group-hover:scale-[1.02]" loading="lazy">
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-4 text-xs">
                                <span class="font-bold uppercase tracking-wider text-[#a17b29]">{{ $post['category'] }}</span>
                                <time class="text-slate-500">{{ $post['date'] }}</time>
                            </div>
                            <h3 class="mt-4 text-xl font-black leading-snug text-[#0b1f3a]">{{ $post['title'] }}</h3>
                            <p class="mt-3 leading-7 text-slate-600">{{ $post['excerpt'] }}</p>
                            <a href="#" class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold text-[#0b1f3a]">Read article <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
