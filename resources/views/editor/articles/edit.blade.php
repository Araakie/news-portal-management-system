@extends('layouts.admin')
@section('header_title', 'Moderate Article')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold mb-4">Direct Article Modification</h3>
            <form action="{{ route('editor.articles.update', $article) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" value="{{ $article->title }}" class="w-full rounded-md border-gray-300">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category_id" class="w-full rounded-md border-gray-300">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $article->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                    <textarea name="content" rows="12" class="w-full rounded-md border-gray-300">{{ $article->content }}</textarea>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-900 transition">Save Modifications</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h3 class="text-lg font-bold text-green-700 mb-4">Approve & Publish</h3>
            <p class="text-sm text-gray-500 mb-4">Once approved, this article will immediately go live on the public site.</p>
            <form action="{{ route('editor.articles.approve', $article) }}" method="POST">
                @csrf @method('PUT')
                <button type="submit" class="w-full py-3 bg-green-600 text-white font-bold rounded-md hover:bg-green-700 transition">✓ Approve & Publish Now</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 border-t-4 border-red-500">
            <h3 class="text-lg font-bold text-red-700 mb-4">Reject Draft</h3>
            <form action="{{ route('editor.articles.reject', $article) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Revision Notes (Required)</label>
                    <textarea name="revision_notes" rows="4" placeholder="Explain what the journalist needs to fix..." class="w-full rounded-md border-gray-300 text-sm" required></textarea>
                </div>
                <button type="submit" class="w-full py-2 bg-red-600 text-white font-bold rounded-md hover:bg-red-700 transition">✗ Reject & Send Back</button>
            </form>
        </div>
    </div>
</div>
@endsection
