@extends('admin.layout')
@section('title', $project->exists ? 'Edit project' : 'Add project')

@section('content')
    <div>
        <a href="{{ route('admin.projects.index') }}" class="text-sm font-bold text-[#a17b29]">← Back to projects</a>
        <h1 class="mt-3 text-3xl font-black text-[#0b1f3a]">{{ $project->exists ? 'Edit project' : 'Add project' }}</h1>
    </div>

    <form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="mt-8 max-w-4xl rounded-lg border border-slate-200 bg-white p-5 sm:p-8">
        @csrf
        @if($project->exists) @method('PUT') @endif
        <div class="grid gap-6 sm:grid-cols-2">
            <div><label for="name" class="text-sm font-bold">Project name</label><input id="name" name="name" value="{{ old('name', $project->name) }}" required class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
            <div><label for="location" class="text-sm font-bold">Location</label><input id="location" name="location" value="{{ old('location', $project->location) }}" required class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
            <div><label for="status" class="text-sm font-bold">Status</label><select id="status" name="status" required class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4">@foreach(['Ongoing','Upcoming','Ready to move'] as $status)<option value="{{ $status }}" @selected(old('status', $project->status) === $status)>{{ $status }}</option>@endforeach</select></div>
            <div><label for="bhk" class="text-sm font-bold">Configurations</label><input id="bhk" name="bhk" value="{{ old('bhk', $project->bhk) }}" placeholder="2, 3 & 4 BHK" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
            <div><label for="price" class="text-sm font-bold">Starting price</label><input id="price" name="price" value="{{ old('price', $project->price) }}" placeholder="₹1.24 Cr onwards" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
            <div><label for="possession" class="text-sm font-bold">Possession</label><input id="possession" name="possession" value="{{ old('possession', $project->possession) }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
            <div><label for="rera" class="text-sm font-bold">RERA number</label><input id="rera" name="rera" value="{{ old('rera', $project->rera) }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
            <div><label for="sort_order" class="text-sm font-bold">Sort order</label><input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order ?? 0) }}" required class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
        </div>
        <div class="mt-6"><label for="image" class="text-sm font-bold">Image URL</label><input id="image" name="image" type="url" value="{{ old('image', $project->image) }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 px-4"></div>
        <label class="mt-6 flex items-center gap-3 text-sm font-bold"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $project->is_active ?? true)) class="h-4 w-4 rounded">Published on website</label>
        @if($errors->any())<div class="mt-6 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <button type="submit" class="mt-8 h-12 rounded-md bg-[#d6b35f] px-6 text-sm font-extrabold text-[#0b1f3a]">{{ $project->exists ? 'Update project' : 'Create project' }}</button>
    </form>
@endsection
