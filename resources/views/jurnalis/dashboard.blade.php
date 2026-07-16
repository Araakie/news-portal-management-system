@extends('layouts.admin')
@section('header_title', 'Jurnalis Dashboard')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-gray-400">
        <p class="text-sm font-medium text-gray-500">My Drafts (Not Submitted)</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['drafts'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-yellow-400">
        <p class="text-sm font-medium text-gray-500">Pending Review</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['pending'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-500">
        <p class="text-sm font-medium text-gray-500">Published</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['published'] }}</p>
    </div>
</div>
<div class="mt-8 flex justify-center">
    <a href="{{ route('jurnalis.articles.create') }}" class="px-8 py-4 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1">
        + Write a New Article
    </a>
</div>
@endsection
