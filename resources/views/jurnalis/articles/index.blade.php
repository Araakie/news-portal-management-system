@extends('layouts.admin')
@section('header_title', 'My Articles')
@section('content')

@if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm font-medium text-sm flex items-center">
        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        {{ session('success') }}
    </div>
@endif

<div class="mb-6 flex justify-end">
    <a href="{{ route('jurnalis.articles.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 font-medium text-sm transition shadow-sm">
        + Write New Article
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Thumbnail</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Title</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($articles as $article)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($article->mediaAssets && $article->mediaAssets->isNotEmpty())
                        <img src="{{ asset('storage/' . $article->mediaAssets->first()->file_path) }}" alt="Cover" class="w-16 h-10 object-cover rounded border bg-gray-50 shadow-xs">
                    @else
                        <div class="w-16 h-10 bg-gray-100 rounded border flex items-center justify-center text-[10px] text-gray-400 font-medium">No Image</div>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm font-bold text-gray-900 max-w-xs truncate">{{ $article->title }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $article->category->name ?? 'Uncategorized' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @if($article->status === 'published')
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Published</span>
                    @elseif($article->status === 'pending_review')
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 animate-pulse">Pending Review</span>
                    @else
                        @if($article->revision_notes)
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Rejected (Needs Edit)</span>
                        @else
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">Draft</span>
                        @endif
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex justify-end space-x-3 items-center">
                    @if($article->status === 'draft')
                        <form action="{{ route('jurnalis.articles.submit', $article) }}" method="POST" onsubmit="return confirm('Submit this article for editor review?');" class="inline">
                            @csrf @method('PUT')
                            <button type="submit" class="text-blue-600 hover:text-blue-900 font-bold transition">Submit</button>
                        </form>
                        <a href="{{ route('jurnalis.articles.edit', $article) }}" class="text-indigo-600 hover:text-indigo-900 transition">Edit</a>
                        <form action="{{ route('jurnalis.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Delete this draft permanently?');" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 transition">Delete</button>
                        </form>
                    @else
                        <a href="{{ route('article.show', $article->slug) }}" target="_blank" class="text-gray-500 hover:text-gray-800 font-medium text-xs flex items-center bg-gray-100 px-2 py-1 rounded">
                            👁️ View Live/Review
                        </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic text-sm">
                    No articles written yet. Start by clicking "+ Write New Article".
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-gray-100">{{ $articles->links() }}</div>
</div>
@endsection