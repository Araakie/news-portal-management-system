<?php

namespace App\Http\Controllers\Jurnalis;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Traits\LogsActivity;

class ArticleController extends Controller
{
    use LogsActivity;

    public function dashboard()
    {
        $stats = [
            'drafts' => Article::where('user_id', auth()->id())->where('status', 'draft')->count(),
            'pending' => Article::where('user_id', auth()->id())->where('status', 'pending_review')->count(),
            'published' => Article::where('user_id', auth()->id())->where('status', 'published')->count(),
        ];
        return view('jurnalis.dashboard', compact('stats'));
    }

    public function index()
    {
        $articles = Article::where('user_id', auth()->id())->with('category')->latest()->paginate(15);
        return view('jurnalis.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('jurnalis.articles.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        // Prevent double submission (lock for 3 seconds per user)
        $lockKey = 'submit_article_lock_' . auth()->id();
        if (\Illuminate\Support\Facades\Cache::has($lockKey)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Proses penyimpanan sedang berjalan. Silakan tunggu beberapa saat.'
                ], 429);
            }
            return redirect()->back()->with('error', 'Proses penyimpanan sedang berjalan. Silakan tunggu beberapa saat.');
        }
        \Illuminate\Support\Facades\Cache::put($lockKey, true, 3);

        $article = Article::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'content' => $request->content,
            'status' => 'draft',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $media = MediaAsset::create([
                'file_name' => $request->file('image')->getClientOriginalName(),
                'file_path' => $path
            ]);
            $article->mediaAssets()->attach($media->id);
        }

        $this->logActivity('Created Draft', 'Authored a new draft titled: ' . $article->title);

        return redirect()->route('jurnalis.articles.index')->with('success', 'Draft saved successfully.');
    }

    public function edit(Article $article)
    {
        if ($article->user_id !== auth()->id()) abort(403);
        $categories = Category::all();
        return view('jurnalis.articles.form', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        if ($article->user_id !== auth()->id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $article->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'content' => $request->content,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $media = MediaAsset::create([
                'file_name' => $request->file('image')->getClientOriginalName(),
                'file_path' => $path
            ]);
            $article->mediaAssets()->attach($media->id);
        }

        $this->logActivity('Updated Draft', 'Updated draft titled: ' . $article->title);

        return redirect()->route('jurnalis.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        if ($article->user_id !== auth()->id()) abort(403);
        $this->logActivity('Deleted Draft', 'Deleted draft titled: ' . $article->title);
        $article->delete();
        return redirect()->route('jurnalis.articles.index')->with('success', 'Article deleted.');
    }

    public function submit(Article $article)
    {
        if ($article->user_id !== auth()->id()) abort(403);
        
        $article->update(['status' => 'pending_review']);
        $this->logActivity('Submitted Review', 'Submitted article for review: ' . $article->title);
        return redirect()->route('jurnalis.articles.index')->with('success', 'Article submitted to Editors for review.');
    }
}