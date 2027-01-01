@extends('layouts.app')

@section('title', 'Projects | Dreame Homes')
@section('meta_description', 'Explore ongoing, upcoming and ready-to-move residential projects by Dreame Homes.')

@section('content')
    <x-page-hero
        eyebrow="Our developments"
        title="Homes for every chapter"
        description="Discover thoughtfully located residences with considered layouts and modern amenities."
        image="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1800&q=85"
    />

    <section class="bg-[#f7f8fa] py-16 sm:py-20" aria-labelledby="projects-heading">
        <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#a17b29]">Featured developments</p>
                    <h2 id="projects-heading" class="mt-3 text-3xl font-black text-[#0b1f3a] sm:text-4xl">Explore our projects</h2>
                </div>
                <div class="flex flex-wrap gap-2" x-data="{ filter: 'All' }">
                    @foreach(['All', 'Ongoing', 'Upcoming', 'Ready to move'] as $filter)
                        <button type="button" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700">{{ $filter }}</button>
                    @endforeach
                </div>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @php
                    $projects = \App\Models\AdminProject::where('is_active', true)
                        ->orderBy('sort_order')
                        ->get();

                    if ($projects->isEmpty()) {
                        $projects = collect(config('site.projects'));
                    } else {
                        $projects = $projects->map(fn ($project) => [
                            'name' => $project->name,
                            'location' => $project->location,
                            'status' => $project->status,
                            'bhk' => $project->bhk,
                            'price' => $project->price,
                            'possession' => $project->possession,
                            'rera' => $project->rera,
                            'image' => $project->image,
                        ]);
                    }
                @endphp
                @foreach($projects as $project)
                    <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        <div class="relative">
                            <img src="{{ $project['image'] }}" alt="{{ $project['name'] }} residential project" class="h-52 w-full object-cover" loading="lazy">
                            <span class="absolute left-4 top-4 rounded-full bg-[#0b1f3a] px-3 py-1.5 text-xs font-bold text-white">{{ $project['status'] }}</span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-xl font-black text-[#0b1f3a]">{{ $project['name'] }}</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ $project['location'] }}</p>
                            <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-slate-100 pt-5">
                                <div>
                                    <dt class="text-xs uppercase tracking-wider text-slate-500">Configuration</dt>
                                    <dd class="mt-1 font-bold text-[#0b1f3a]">{{ $project['bhk'] }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs uppercase tracking-wider text-slate-500">Starting</dt>
                                    <dd class="mt-1 font-bold text-[#0b1f3a]">{{ $project['price'] }}</dd>
                                </div>
                            </dl>
                            <p class="mt-4 text-xs leading-5 text-slate-500">RERA: {{ $project['rera'] }}</p>
                            <a href="{{ route('contact') }}" class="mt-5 inline-flex h-11 w-full items-center justify-center rounded-md bg-[#d6b35f] text-sm font-extrabold text-[#0b1f3a] hover:bg-[#ecc978]">View details</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
