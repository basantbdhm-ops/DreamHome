@extends('admin.layout')
@section('title', 'Newsletter leads')

@section('content')
    <h1 class="text-3xl font-black text-[#0b1f3a]">Newsletter subscriptions</h1>
    <div class="mt-8 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Email</th><th class="px-5 py-3">Subscribed</th><th class="px-5 py-3">Consent date</th><th class="px-5 py-3">Source</th></tr></thead>
            <tbody class="divide-y divide-slate-100">@forelse($subscriptions as $subscription)<tr><td class="px-5 py-4 font-bold">{{ $subscription->email }}</td><td class="px-5 py-4">{{ $subscription->subscribed_at?->format('d M Y, h:i A') }}</td><td class="px-5 py-4">{{ $subscription->marketing_consent_at?->format('d M Y, h:i A') }}</td><td class="px-5 py-4">{{ $subscription->source }}</td></tr>@empty<tr><td colspan="4" class="px-5 py-12 text-center text-slate-400">No newsletter subscriptions yet.</td></tr>@endforelse</tbody>
        </table></div>
        @if($subscriptions->hasPages())<div class="border-t border-slate-100 p-4">{{ $subscriptions->links() }}</div>@endif
    </div>
@endsection
