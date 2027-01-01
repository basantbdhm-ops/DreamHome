@extends('admin.layout')
@section('title', 'Website content')

@section('content')
    <div>
        <h1 class="text-3xl font-black text-[#0b1f3a]">Website content</h1>
        <p class="mt-2 text-sm text-slate-500">Update key details displayed on the public website.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8 max-w-4xl rounded-lg border border-slate-200 bg-white p-5 sm:p-8">
        @csrf
        @method('PUT')
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="brand_name" class="text-sm font-bold text-[#0b1f3a]">Brand name</label>
                <input id="brand_name" name="brand_name" value="{{ old('brand_name', $settings['brand_name'] ?? 'Dreame Homes') }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4 text-sm">
            </div>
            <div>
                <label for="brand_phone" class="text-sm font-bold text-[#0b1f3a]">Phone number</label>
                <input id="brand_phone" name="brand_phone" value="{{ old('brand_phone', $settings['brand_phone'] ?? '+91 99715 30966') }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4 text-sm">
            </div>
        </div>
        <div class="mt-6">
            <label for="hero_heading" class="text-sm font-bold text-[#0b1f3a]">Hero heading</label>
            <input id="hero_heading" name="hero_heading" value="{{ old('hero_heading', $settings['hero_heading'] ?? 'A better address for your next chapter.') }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4 text-sm">
        </div>
        <div class="mt-6">
            <label for="hero_description" class="text-sm font-bold text-[#0b1f3a]">Hero description</label>
            <textarea id="hero_description" name="hero_description" rows="4" class="mt-2 w-full rounded-md border border-slate-300 px-4 py-3 text-sm">{{ old('hero_description', $settings['hero_description'] ?? 'Thoughtfully designed homes with spacious layouts, trusted construction and a complete lifestyle.') }}</textarea>
        </div>
        <div class="mt-6 grid gap-6 sm:grid-cols-2">
            <div>
                <label for="hero_location" class="text-sm font-bold text-[#0b1f3a]">Hero location</label>
                <input id="hero_location" name="hero_location" value="{{ old('hero_location', $settings['hero_location'] ?? 'Whitefield, Bengaluru') }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4 text-sm">
            </div>
            <div>
                <label for="hero_image" class="text-sm font-bold text-[#0b1f3a]">Hero image URL</label>
                <input id="hero_image" name="hero_image" type="url" value="{{ old('hero_image', $settings['hero_image'] ?? '') }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4 text-sm">
            </div>
        </div>

        @if($errors->any())
            <div class="mt-6 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <button type="submit" class="mt-8 h-12 rounded-md bg-[#d6b35f] px-6 text-sm font-extrabold text-[#0b1f3a] hover:bg-[#ecc978]">Save changes</button>
    </form>
@endsection
