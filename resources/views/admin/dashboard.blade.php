@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
    <div>
        <p class="text-sm text-slate-500">Welcome back, {{ auth()->user()->name }}</p>
        <h1 class="mt-1 text-3xl font-black text-[#0b1f3a]">Website overview</h1>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Projects', $projectCount, 'Total developments', route('admin.projects.index')],
            ['Active', $activeProjectCount, 'Published projects', route('admin.projects.index')],
            ['Site visits', $visitCount, 'Visit requests', route('admin.leads.visits')],
            ['Newsletter', $newsletterCount, 'Subscriptions', route('admin.leads.newsletters')],
        ] as [$label, $value, $detail, $link])
            <a href="{{ $link }}" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
                <p class="mt-3 text-4xl font-black text-[#0b1f3a]">{{ $value }}</p>
                <p class="mt-2 text-xs text-slate-400">{{ $detail }}</p>
            </a>
        @endforeach
    </div>

    <section class="mt-8 rounded-lg border border-slate-200 bg-white">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h2 class="font-black text-[#0b1f3a]">Recent site visit requests</h2>
            <a href="{{ route('admin.leads.visits') }}" class="text-sm font-bold text-[#a17b29]">View all</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Project</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Time</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentVisits as $lead)
                        <tr><td class="px-5 py-4 font-bold">{{ $lead->name ?: $lead->mobile ?: $lead->email ?: 'Visitor' }}</td><td class="px-5 py-4">{{ $lead->project }}</td><td class="px-5 py-4">{{ $lead->visit_date?->format('d M Y') }}</td><td class="px-5 py-4">{{ $lead->visit_time }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">No site visit requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
