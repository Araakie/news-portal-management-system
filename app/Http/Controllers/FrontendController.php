<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $breakingNews = Article::where('status', 'published')
            ->with(['category', 'mediaAssets'])
            ->latest()
            ->first();

        $trendingArticles = Article::where('status', 'published')
            ->where('id', '!=', $breakingNews ? $breakingNews->id : 0)
            ->with(['category'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        $latestNews = Article::where('status', 'published')
            ->with(['category', 'mediaAssets', 'author'])
            ->latest()
            ->paginate(6);

        $popularArticles = Article::where('status', 'published')
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.index', compact('breakingNews', 'trendingArticles', 'latestNews', 'popularArticles'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('frontend.show', compact('article'));
    }
}
