<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::latest()->get();

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Article::create($this->validatedData($request));

        return redirect()->route('admin.articles.index')->with('success', 'Article publié.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $article->update($this->validatedData($request, $article->id));

        return redirect()->route('admin.articles.index')->with('success', 'Article mis à jour.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Article supprimé.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'unique:articles,slug,' . ($ignoreId ?? 'NULL')],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'tags_input' => ['nullable', 'string', 'max:300'],
            'reading_time' => ['required', 'integer', 'min:1', 'max:120'],
        ]);

        $tags = array_values(array_filter(array_map('trim', explode(',', $data['tags_input'] ?? ''))));
        $isPublished = $request->boolean('is_published');

        return [
            'title' => $data['title'],
            'slug' => !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']),
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'tags' => $tags,
            'reading_time' => $data['reading_time'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ];
    }
}
