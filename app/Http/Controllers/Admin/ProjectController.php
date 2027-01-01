<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminProject;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return view('admin.projects.index', [
            'projects' => AdminProject::orderBy('sort_order')->latest('id')->paginate(12),
        ]);
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new AdminProject()]);
    }

    public function store(Request $request)
    {
        AdminProject::create($this->validated($request));

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(AdminProject $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, AdminProject $project)
    {
        $project->update($this->validated($request));

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(AdminProject $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['required', 'string', 'max:120'],
            'status' => ['required', 'in:Ongoing,Upcoming,Ready to move'],
            'bhk' => ['nullable', 'string', 'max:50'],
            'price' => ['nullable', 'string', 'max:50'],
            'possession' => ['nullable', 'string', 'max:50'],
            'rera' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
