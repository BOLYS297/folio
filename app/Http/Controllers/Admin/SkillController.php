<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $skills = Skill::orderBy('category')->orderBy('sort_order')->get();

        return view('admin.skills.index', compact('skills'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:80'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:40'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        Skill::create([
            ...$data,
            'is_primary' => $request->boolean('is_primary'),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Compétence ajoutée.');
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:80'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:40'],
        ]);

        $skill->update($data);

        return back()->with('success', 'Compétence mise à jour.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return back()->with('success', 'Compétence supprimée.');
    }
}
