@extends('admin.layout')
@section('title', 'Site visit leads')

@section('content')
    <h1 class="text-3xl font-black text-[#0b1f3a]">Site visit leads</h1>
    <div class="mt-8 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Visitor</th><th class="px-5 py-3">Contact</th><th class="px-5 py-3">Project</th><th class="px-5 py-3">Visit</th><th class="px-5 py-3">Consent</th></tr></thead>
            <tbody class="divide-y divide-slate-100">@forelse($leads as $lead)<tr><td class="px-5 py-4 font-bold">{{ $lead->name ?: '—' }}</td><td class="px-5 py-4">{{ $lead->mobile ?: $lead->email ?: '—' }}</td><td class="px-5 py-4">{{ $lead->project ?: '—' }}</td><td class="px-5 py-4">{{ $lead->visit_date?->format('d M Y') }}<br><span class="text-slate-500">{{ $lead->visit_time }}</span></td><td class="px-5 py-4">{{ $lead->marketing_consent ? 'Yes' : 'No' }}</td></tr>@empty<tr><td colspan="5" class="px-5 py-12 text-center text-slate-400">No site visit leads yet.</td></tr>@endforelse</tbody>
        </table></div>
        @if($leads->hasPages())<div class="border-t border-slate-100 p-4">{{ $leads->links() }}</div>@endif
    </div>
@endsection
