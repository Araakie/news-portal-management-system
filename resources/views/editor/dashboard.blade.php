@extends('layouts.admin')
@section('header_title', 'Editor Dashboard')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-yellow-400">
        <p class="text-sm font-medium text-gray-500">Pending Review</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $pendingCount }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-green-500">
        <p class="text-sm font-medium text-gray-500">Approved & Published</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $approvedCount }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-red-500">
        <p class="text-sm font-medium text-gray-500">Rejected Drafts</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $rejectedCount }}</p>
    </div>
</div>
@endsection
