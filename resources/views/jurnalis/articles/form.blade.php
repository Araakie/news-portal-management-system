@extends('layouts.admin')
@section('header_title', isset($article) ? 'Edit Draft' : 'Write New Article')
@section('content')

@if(isset($article) && $article->revision_notes)
<div class="mb-6 p-4 rounded-xl bg-red-50 border-l-4 border-red-500 shadow-sm">
    <h3 class="text-red-800 font-bold mb-2 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        Revision Notes from Editor
    </h3>
    <p class="text-red-700 text-sm italic">"{{ $article->revision_notes }}"</p>
    <p class="text-red-600 text-xs mt-2 font-semibold">Please address these issues before submitting again.</p>
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form action="{{ isset($article) ? route('jurnalis.articles.update', $article) : route('jurnalis.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($article)) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" 
                           class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('title') border-red-500 @enderror" required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                    <textarea name="content" rows="15" 
                              class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('content') border-red-500 @enderror" required>{{ old('content', $article->content ?? '') }}</textarea>
                    @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category_id" class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('category_id') border-red-500 @enderror" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (old('category_id', $article->category_id ?? '') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-sm @error('image') border-red-500 @enderror">
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    
                    @if(isset($article) && $article->mediaAssets->isNotEmpty())
                        <div class="mt-3 p-2 bg-white border rounded-md">
                            <p class="text-[10px] text-gray-400 font-semibold uppercase mb-1">Current Active Thumbnail:</p>
                            <img src="{{ asset('storage/' . $article->mediaAssets->first()->file_path) }}" alt="Thumbnail" class="w-full h-28 object-cover rounded border shadow-sm">
                            <p class="text-[11px] text-amber-600 mt-1.5 italic">Uploading a new one will replace or add to it.</p>
                        </div>
                    @endif
                </div>

                <button type="submit" class="w-full py-3 bg-gray-900 text-white rounded-lg hover:bg-black font-medium transition shadow-md">
                    {{ isset($article) ? 'Save Draft Updates' : 'Save as Draft' }}
                </button>
                <p class="text-xs text-gray-500 text-center mt-2">You can submit it for review from your My Articles list after saving.</p>
            </div>
        </div>
    </form>
</div>
@endsection