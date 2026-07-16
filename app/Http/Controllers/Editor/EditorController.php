<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Traits\LogsActivity;

class EditorController extends Controller
{
    use LogsActivity;

    public function dashboard()
    {
        $pendingCount = Article::where('status', 'pending_review')->count();
        $approvedCount = Article::where('status', 'published')->count();
        $rejectedCount = Article::where('status', 'draft')->whereNotNull('revision_notes')->count();

        return view('editor.dashboard', compact('pendingCount', 'approvedCount', 'rejectedCount'));
    }

    public function index()
    {
        $articles = Article::where('status', 'pending_review')->with(['author', 'category'])->paginate(15);
        return view('editor.articles.index', compact('articles'));
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('editor.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string'
        ]);

        $article->update([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'content' => $request->content
        ]);

        $this->logActivity('Modified Draft', 'Modified article during review: ' . $article->title);

        return redirect()->route('editor.articles.index')->with('success', 'Article modified successfully. You can now approve or reject it.');
    }

    public function approve(Request $request, Article $article)
    {
        $isHeadline = $request->has('is_headline');
        $isBreakingNews = $request->has('is_breaking_news');

        // Optional: If you only want ONE breaking news or headline at a time, you'd reset others here.
        // For now, we just set the flags based on Editor's checkbox.

        $article->update([
            'status' => 'published', 
            'revision_notes' => null,
            'is_headline' => $isHeadline,
            'is_breaking_news' => $isBreakingNews,
            'published_at' => now()
        ]);

        $this->logActivity('Published Article', 'Approved and published: ' . $article->title);

        return redirect()->route('editor.articles.index')->with('success', 'Article approved and published.');
    }

    public function reject(Request $request, Article $article)
    {
        $request->validate(['revision_notes' => 'required|string']);
        $article->update([
            'status' => 'draft',
            'revision_notes' => $request->revision_notes
        ]);

        $this->logActivity('Rejected Draft', 'Rejected article: ' . $article->title);

        return redirect()->route('editor.articles.index')->with('success', 'Article rejected and sent back to author.');
    }

    // Direct Upload functionality
    public function create()
    {
        $categories = Category::all();
        return view('editor.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $isHeadline = $request->has('is_headline');
        $isBreakingNews = $request->has('is_breaking_news');

        $article = Article::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'content' => $request->content,
            'status' => 'published', // Instantly published
            'is_headline' => $isHeadline,
            'is_breaking_news' => $isBreakingNews,
            'published_at' => now(),
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $media = MediaAsset::create([
                'file_name' => $request->file('image')->getClientOriginalName(),
                'file_path' => $path
            ]);
            $article->mediaAssets()->attach($media->id);
        }

        $this->logActivity('Direct Upload', 'Published directly: ' . $article->title);

        return redirect()->route('editor.dashboard')->with('success', 'News published instantly!');
    }

    public function analytics()
    {
        $published = Article::where('status', 'published')->with('author')->latest('updated_at')->take(20)->get();
        $rejected = Article::where('status', 'draft')->whereNotNull('revision_notes')->with('author')->latest('updated_at')->take(20)->get();

        return view('editor.analytics', compact('published', 'rejected'));
    }
}
