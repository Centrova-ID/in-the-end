<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'In The End — Pre-Register Now')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#050e07] text-gray-200 antialiased">
    {{-- Page Content --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="border-t border-emerald-900/40 bg-[#050e07] py-6">
        <div class="mx-auto max-w-7xl px-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-gray-500">
            <p>Copyright 2026 &reg; Ether Creative Indonesia &reg;</p>
            <a href="{{ route('terms') }}" class="text-emerald-400 hover:text-emerald-300 transition-colors">
                Term of Services
            </a>
        </div>
    </footer>
</body>
</html>
