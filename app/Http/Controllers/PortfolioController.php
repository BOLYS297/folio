<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $projects = Project::published()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $skills = Skill::orderBy('sort_order')
            ->orderByDesc('level')
            ->get()
            ->groupBy('category');

        $articles = Article::published()
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $settings = SiteSetting::allKeyed();

        return view('portfolio.index', compact('projects', 'skills', 'articles', 'settings'));
    }

    public function showProject(Project $project): View
    {
        abort_unless($project->status === 'published', 404);

        $settings = SiteSetting::allKeyed();

        return view('portfolio.project', compact('project', 'settings'));
    }

    public function showArticle(Article $article): View
    {
        abort_unless($article->is_published, 404);

        $article->increment('views_count');
        $settings = SiteSetting::allKeyed();

        return view('portfolio.article', compact('article', 'settings'));
    }

    public function storeContact(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'max:200'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $contact = ContactMessage::create([
            ...$validated,
            'status' => 'unread',
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Message transmis avec succès. Réponse sous 24h.',
                'id' => $contact->id,
            ], 201);
        }

        return back()->with('contact_success', 'Message transmis avec succès. Réponse sous 24h.');
    }

    public function apiOverview(): JsonResponse
    {
        return response()->json([
            'engineer' => SiteSetting::allKeyed(),
            'projects' => Project::published()->orderBy('sort_order')->get(),
            'skills' => Skill::orderBy('sort_order')->get(),
            'articles' => Article::published()->orderByDesc('published_at')->get(['id', 'title', 'slug', 'excerpt', 'tags', 'reading_time', 'published_at']),
        ]);
    }
}
