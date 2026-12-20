<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'projects' => Project::count(),
            'published_projects' => Project::published()->count(),
            'articles' => Article::count(),
            'skills' => Skill::count(),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
            'total_messages' => ContactMessage::count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $settings = SiteSetting::allKeyed();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $keys = [
            'developer_name',
            'role_title',
            'availability',
            'location',
            'bio_short',
            'github_url',
            'linkedin_url',
            'email_contact',
            'years_exp',
            'story',
        ];

        $validated = $request->validate([
            'cv' => 'nullable|file|mimes:pdf|max:2048',
            'portrait' => 'nullable|file|image|mimes:jpeg,png,webp|max:2048',
            'developer_name' => ['required', 'string', 'max:100'],
            'role_title' => ['required', 'string', 'max:150'],
            'availability' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:100'],
            'bio_short' => ['required', 'string', 'max:500'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'email_contact' => ['required', 'email', 'max:180'],
            'story' => ['nullable', 'string', 'max:3000'],
            'years_exp' => ['nullable', 'string', 'max:20'],
        ]);

        foreach (['portrait', 'cv'] as $field) {
            if ($request->hasFile($field)) {
                SiteSetting::setValue($field, '/storage/'.$request->file($field)->store('profile', 'public'));
            }
        }

        foreach ($keys as $key) {
            SiteSetting::setValue($key, $validated[$key] ?? '');
        }

        return back()->with('success', 'Paramètres du profil mis à jour.');
    }
}
