<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin · MentorBridge</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body class="h-full font-sans">
<div x-data="{open:false}" class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed z-30 lg:static lg:translate-x-0 inset-y-0 left-0 w-64 bg-brand-900 text-white flex flex-col transition-transform duration-300">
        <div class="h-16 flex items-center gap-2 px-6 border-b border-white/10">
            <div class="h-8 w-8 rounded-lg bg-white/10 flex items-center justify-center font-bold">M</div>
            <span class="font-bold">Admin Panel</span>
        </div>
         <nav class="flex-1 overflow-y-auto py-4 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-6 py-2 hover:bg-white/10">Dashboard</a>
                <a href="{{ route('admin.pages.index') }}" class="block px-6 py-2 hover:bg-white/10">Pages Builder</a>
                
                <div class="px-6 py-2 text-xs uppercase tracking-widest text-brand-400 mt-4">Content</div>
                @foreach(['programs','mentors','testimonials','partners','events','faqs','resources','values'] as $res)
                    <a href="{{ route('admin.content.index', $res) }}" class="block px-6 py-2 hover:bg-white/10 capitalize">{{ $res }}</a>
                @endforeach

                <div class="px-6 py-2 text-xs uppercase tracking-widest text-brand-400 mt-4">Community</div>
                <a href="{{ route('admin.applications.index') }}" class="block px-6 py-2 hover:bg-white/10">Applications</a>
                <a href="{{ route('admin.messages.index') }}" class="block px-6 py-2 hover:bg-white/10">Messages</a>
         </nav>
        <div class="p-4 border-t border-white/10 text-sm">
            <div class="text-brand-200">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button class="text-xs text-brand-300 hover:text-white">Log out</button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b flex items-center justify-between px-4 sm:px-6">
            <button @click="open = !open" class="lg:hidden p-2 rounded-md hover:bg-gray-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="font-semibold text-gray-800">@yield('heading','Dashboard')</h1>
            <a href="{{ route('home') }}" target="_blank" class="text-sm text-brand-600 hover:underline">View Site ↗</a>
        </header>

        <main class="flex-1 p-4 sm:p-6 overflow-x-auto">
            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-lg p-3 text-sm">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>