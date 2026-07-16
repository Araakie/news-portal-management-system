@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
    <!-- Breaking News (Left) -->
    <div class="lg:col-span-2 relative group cursor-pointer overflow-hidden rounded-xl shadow-lg">
        @if($breakingNews)
            @php 
                $media = $breakingNews->mediaAssets->first();
                $image = $media ? (str_starts_with($media->file_path, 'http') ? $media->file_path : asset('storage/'.$media->file_path)) : 'https://images.unsplash.com/photo-1495020689067-958852a7765e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'; 
            @endphp
            <div class="h-96 bg-cover bg-center transition duration-500 transform group-hover:scale-105" style="background-image: url('{{ $image }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-6">
                <span class="inline-block px-3 py-1 mb-3 text-xs font-semibold tracking-wider text-white uppercase bg-red-600 rounded-full">Breaking</span>
                <h1 class="text-3xl font-bold text-white mb-2 leading-tight">
                    <a href="{{ route('article.show', $breakingNews->slug) }}" class="hover:underline">{{ $breakingNews->title }}</a>
                </h1>
                <p class="text-gray-300 text-sm flex items-center">
                    <span>{{ $breakingNews->created_at->diffForHumans() }}</span>
                </p>
            </div>
        @else
            <!-- Placeholder if no breaking news -->
            <div class="h-96 bg-cover bg-center transition duration-500 transform group-hover:scale-105" style="background-image: url('https://images.unsplash.com/photo-1585829365295-ab7cd400c167?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-6">
                <span class="inline-block px-3 py-1 mb-3 text-xs font-semibold tracking-wider text-white uppercase bg-red-600 rounded-full">Breaking</span>
                <h1 class="text-3xl font-bold text-white mb-2 leading-tight">
                    Welcome to The Daily Pulse
                </h1>
                <p class="text-gray-300 text-sm">Stay updated with the latest news</p>
            </div>
        @endif
    </div>

    <!-- Trending Now (Right) -->
    <div class="flex flex-col justify-between space-y-4">
        <h2 class="text-xl font-bold border-b-2 border-blue-600 pb-2 inline-block">Trending Now</h2>
        <div class="flex-1 space-y-6">
            @forelse($trendingArticles as $article)
            <div class="flex space-x-4 group">
                <div class="flex-1">
                    <span class="text-xs font-semibold text-blue-600 uppercase">{{ $article->category->name }}</span>
                    <h3 class="text-md font-bold text-gray-900 leading-snug mt-1 group-hover:text-blue-600 transition">
                        <a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a>
                    </h3>
                    <p class="text-xs text-gray-500 mt-2">{{ $article->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-500">No trending articles at the moment.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
    <!-- Latest News Grid (Left 2 cols) -->
    <div class="lg:col-span-2">
        <h2 class="text-2xl font-bold border-b-2 border-gray-200 pb-2 mb-6">Latest News</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($latestNews as $article)
            <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition">
                @php 
                    $media = $article->mediaAssets->first();
                    $image = $media ? (str_starts_with($media->file_path, 'http') ? $media->file_path : asset('storage/'.$media->file_path)) : 'https://images.unsplash.com/photo-1495020689067-958852a7765e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'; 
                @endphp
                <a href="{{ route('article.show', $article->slug) }}" class="block h-48 overflow-hidden">
                    <img src="{{ $image }}" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" alt="{{ $article->title }}">
                </a>
                <div class="p-5">
                    <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">{{ $article->category->name }}</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-2 leading-tight hover:text-blue-600 transition">
                        <a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a>
                    </h3>
                    <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                        <span>By {{ $article->author->name }}</span>
                        <span>{{ $article->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-500">No recent articles published yet.</p>
            @endforelse
        </div>
        <div class="mt-8">
            {{ $latestNews->links() }}
        </div>
    </div>

    <!-- Sidebar: Most Popular (Right col) -->
    <div>
        <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
            <h2 class="text-xl font-bold border-b-2 border-red-500 pb-2 mb-6">Most Popular</h2>
            <ol class="list-decimal list-inside space-y-6">
                @forelse($popularArticles as $index => $article)
                <li class="font-bold text-lg text-gray-400">
                    <div class="inline-block align-top ml-2">
                        <span class="block text-xs font-semibold text-gray-500 uppercase">{{ $article->category->name }}</span>
                        <a href="{{ route('article.show', $article->slug) }}" class="block text-base font-bold text-gray-900 hover:text-blue-600 transition leading-snug mt-1">
                            {{ $article->title }}
                        </a>
                    </div>
                </li>
                @empty
                <p class="text-sm text-gray-500">Not enough data.</p>
                @endforelse
            </ol>
        </div>
    </div>
</div>
@endsection
