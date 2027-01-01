@extends('admin.layout')
@section('title', 'Projects')

@section('content')
    <div class="flex items-end justify-between gap-4">
        <div><h1 class="text-3xl font-black text-[#0b1f3a]">Projects</h1><p class="mt-2 text-sm text-slate-500">Manage public project listings.</p></div>
        <a href="{{ route('admin.projects.create') }}" class="h-11 shrink-0 rounded-md bg-[#d6b35f] px-5 text-sm font-extrabold leading-[44px] text-[#0b1f3a] hover:bg-[#ecc978]">Add project</a>
    </div>

    <div class="mt-8 overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3">Project</th><th class="px-5 py-3">Location</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Published</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($projects as $project)
                        <tr>
                            <td class="px-5 py-4 font-bold text-[#0b1f3a]">{{ $project->name }}</td>
                            <td class="px-5 py-4">{{ $project->location }}</td>
                            <td class="px-5 py-4">{{ $project->status }}</td>
                            <td class="px-5 py-4"><span class="{{ $project->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} rounded-full px-3 py-1 text-xs font-bold">{{ $project->is_active ? 'Yes' : 'No' }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="font-bold text-[#a17b29]">Edit</a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?')">@csrf @method('DELETE')<button type="submit" class="font-bold text-red-600">Delete</button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-400">No projects have been added.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($projects->hasPages())<div class="border-t border-slate-100 p-4">{{ $projects->links() }}</div>@endif
    </div>
@endsection
