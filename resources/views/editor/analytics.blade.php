@extends('layouts.admin')
@section('header_title', 'Editorial Analytics')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-green-50">
            <h3 class="font-bold text-green-800">Recently Published</h3>
        </div>
        <ul class="divide-y divide-gray-100">
            @forelse($published as $article)
            <li class="p-4 hover:bg-gray-50">
                <p class="font-semibold text-sm">{{ $article->title }}</p>
                <p class="text-xs text-gray-500 mt-1">By {{ $article->author->name }} • {{ $article->published_at ?? $article->updated_at->diffForHumans() }}</p>
            </li>
            @empty
            <li class="p-4 text-sm text-gray-500">No published articles yet.</li>
            @endforelse
        </ul>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-red-50">
            <h3 class="font-bold text-red-800">Recently Rejected</h3>
        </div>
        <ul class="divide-y divide-gray-100">
            @forelse($rejected as $article)
            <li class="p-4 hover:bg-gray-50">
                <p class="font-semibold text-sm">{{ $article->title }}</p>
                <div class="mt-2 p-3 bg-red-50 text-red-700 text-xs rounded border border-red-100 italic">
                    "{{ $article->revision_notes }}"
                </div>
                <p class="text-xs text-gray-500 mt-2">By {{ $article->author->name }} • {{ $article->updated_at->diffForHumans() }}</p>
            </li>
            @empty
            <li class="p-4 text-sm text-gray-500">No rejected articles yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
