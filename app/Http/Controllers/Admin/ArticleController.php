<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $articles = Article::query()
            ->with('author')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'content' => ['required', 'string', 'max:50000'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $article = Article::query()->create([
            'title' => $data['title'],
            'slug' => $this->slugify($data['title']),
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'is_published' => $request->boolean('is_published'),
            'author_id' => $request->user()->id,
        ]);

        Activity::log('article.create', 'Article', $article->id, ['title' => $article->title]);

        return redirect()->route('admin.article.index')->with('success', 'Artikel "'.$article->title.'" berhasil dibuat.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'content' => ['required', 'string', 'max:50000'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $article->update([
            'title' => $data['title'],
            'slug' => $article->title === $data['title'] ? $article->slug : $this->slugify($data['title'], $article),
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'is_published' => $request->boolean('is_published'),
        ]);

        Activity::log('article.update', 'Article', $article->id, ['title' => $article->title]);

        return redirect()->route('admin.article.index')->with('success', 'Artikel "'.$article->title.'" berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $title = $article->title;
        $article->delete();

        Activity::log('article.destroy', 'Article', $article->id, ['title' => $title]);

        return redirect()->route('admin.article.index')->with('success', 'Artikel "'.$title.'" dihapus.');
    }

    private function slugify(string $title, ?Article $ignore = null): string
    {
        $slug = Str::slug($title) ?: 'artikel-'.uniqid();
        $base = $slug;
        $attempt = 2;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
                ->exists()
        ) {
            $slug = $base.'-'.$attempt++;
        }

        return $slug;
    }
}
