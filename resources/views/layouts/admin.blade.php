<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'The Daily Pulse') }} - Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex h-screen overflow-hidden">
    
    <aside class="w-64 bg-gray-900 text-white flex flex-col h-full shadow-xl z-20">
        <div class="h-16 flex items-center px-6 border-b border-gray-800">
            <a href="/" class="text-xl font-bold tracking-tighter text-white">
                The Daily <span class="text-blue-500">Pulse</span>
            </a>
        </div>
        
        <div class="p-4">
            <div class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-2">Menu Utama</div>
            <nav class="space-y-1">
                @php $role = auth()->user()->role->name ?? ''; @endphp
                
                @if($role === 'Admin')
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Dashboard Statistik</a>
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('admin.users.*') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Manajemen User</a>
                    <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Manajemen Kategori</a>
                    <a href="{{ route('admin.tags.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('admin.tags.*') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Manajemen Tag</a>
                
                @elseif($role === 'Editor')
                    <a href="{{ route('editor.dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('editor.dashboard') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Dashboard Editor</a>
                    <a href="{{ route('editor.articles.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('editor.articles.*') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Antrean Review</a>
                    <a href="{{ route('editor.analytics') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('editor.analytics') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Analitik Editorial</a>
                
                {{-- PERBAIKAN: Menu khusus untuk posisi Author --}}
                @elseif($role === 'Author')
                    <a href="{{ route('author.dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('author.dashboard') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Dashboard Author</a>
                    <a href="{{ route('author.articles.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('author.articles.*') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Artikel Saya</a>
                    <a href="{{ route('author.articles.create') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('author.articles.create') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Tulis Artikel Baru</a>
                
                {{-- PERBAIKAN: Menu khusus untuk posisi Jurnalis --}}
                @elseif($role === 'Jurnalis')
                    <a href="{{ route('jurnalis.dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('jurnalis.dashboard') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Dashboard Jurnalis</a>
                    <a href="{{ route('jurnalis.articles.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('jurnalis.articles.*') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Artikel Saya</a>
                    <a href="{{ route('jurnalis.articles.create') }}" class="block px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-800 hover:text-blue-400 transition {{ request()->routeIs('jurnalis.articles.create') ? 'bg-gray-800 text-blue-400' : 'text-gray-300' }}">Tulis Artikel Baru</a>
                @endif
            </nav>
        </div>
        
        <div class="mt-auto p-4 border-t border-gray-800">
            <div class="flex items-center">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ $role }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 text-gray-400 hover:text-white hover:bg-gray-800 rounded-md transition" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full bg-gray-50 overflow-y-auto">
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10 sticky top-0">
            <div class="text-lg font-semibold text-gray-800">@yield('header_title', 'Dashboard')</div>
            <a href="/" class="text-sm text-blue-600 hover:underline font-medium">View Website &rarr;</a>
        </header>

        <div class="p-6">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-md bg-green-50 border border-green-200">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 rounded-md bg-red-50 border border-red-200">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</body>
</html>