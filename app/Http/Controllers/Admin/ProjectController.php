<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::orderBy('sort_order')->orderByDesc('created_at')->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project]);
    }

    public function store(Request $request): RedirectResponse
    {
        Project::create($this->validatedData($request));

        return redirect()->route('admin.projects.index')->with('success', 'Projet créé avec succès.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validatedData($request, $project->id));

        return redirect()->route('admin.projects.index')->with('success', 'Projet mis à jour.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Projet supprimé.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'image' => 'nullable|file|image|mimes:jpeg,png,webp|max:2048',
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'unique:projects,slug,'.($ignoreId ?? 'NULL')],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:80'],
            'tech_stack_input' => ['nullable', 'string', 'max:500'],
            'metrics_input' => ['nullable', 'string', 'max:500'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'status' => ['required', 'in:published,draft'],
        ]);

        $techStack = array_values(array_filter(array_map('trim', explode(',', $data['tech_stack_input'] ?? ''))));

        $metrics = [];
        foreach (explode("\n", $data['metrics_input'] ?? '') as $line) {
            if (str_contains($line, ':')) {
                [$k, $v] = array_map('trim', explode(':', $line, 2));
                if ($k !== '' && $v !== '') {
                    $metrics[$k] = $v;
                }
            }
        }

        return [
            ...($request->hasFile('image') ? ['image_url' => '/storage/'.$request->file('image')->store('projects', 'public')] : []),
            'title' => $data['title'],
            'slug' => ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']),
            'tagline' => $data['tagline'],
            'description' => $data['description'],
            'category' => $data['category'],
            'tech_stack' => $techStack,
            'metrics' => $metrics ?: null,
            'live_url' => $data['live_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $data['sort_order'] ?? 0,
            'status' => $data['status'],
        ];
    }
}
