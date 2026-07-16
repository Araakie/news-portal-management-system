@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm mt-8">
    <!-- Category & Title -->
    <div class="mb-6">
        <a href="#" class="text-xs font-bold text-blue-600 uppercase tracking-wider hover:underline">{{ $article->category->name }}</a>
        <h1 class="text-4xl font-extrabold text-gray-900 mt-2 mb-4 leading-tight">{{ $article->title }}</h1>
        
        <div class="flex items-center text-sm text-gray-500 space-x-4 border-b border-gray-100 pb-6">
            <div class="flex items-center">
                <span class="font-medium text-gray-700">By {{ $article->author->name ?? 'Staff' }}</span>
            </div>
            <span>•</span>
            <div class="flex items-center">
                <span>{{ $article->created_at->format('F d, Y \a\t H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Featured Image -->
    @if($article->mediaAssets->isNotEmpty())
    @php 
        $mediaPath = $article->mediaAssets->first()->file_path;
        $imgUrl = str_starts_with($mediaPath, 'http') ? $mediaPath : asset('storage/'.$mediaPath);
    @endphp
    <div class="mb-10 rounded-lg overflow-hidden shadow-md">
        <img src="{{ $imgUrl }}" 
             alt="{{ $article->title }}" 
             class="w-full h-auto object-cover">
    </div>
    @endif

    <!-- Content -->
    <article class="prose prose-lg prose-blue max-w-none text-gray-800 leading-relaxed">
        {!! nl2br(e($article->content)) !!}
    </article>

    <!-- Tags -->
    @if($article->tags->isNotEmpty())
    <div class="mt-12 pt-6 border-t border-gray-100 flex items-center space-x-2">
        <span class="text-sm font-semibold text-gray-700">Tags:</span>
        @foreach($article->tags as $tag)
            <a href="#" class="inline-block px-3 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full hover:bg-blue-100 hover:text-blue-700 transition">
                #{{ $tag->name }}
            </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
