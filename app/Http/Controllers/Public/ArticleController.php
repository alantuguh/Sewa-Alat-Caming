<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()->published()->orderBy('created_at', 'desc')->paginate(9)->withQueryString();

        return view('public.articles', ['articles' => $articles]);
    }

    public function show(string $slug): View
    {
        $article = Article::query()->published()->where('slug', $slug)->firstOrFail();

        return view('public.article-show', [
            'article' => $article,
            'others' => Article::query()->published()->whereKeyNot($article->id)->take(3)->get(),
        ]);
    }
}
