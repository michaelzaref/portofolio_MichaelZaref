<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $portfolio['name'] }} — {{ $portfolio['title'] }}. {{ $portfolio['tagline'] }}">
    <title>{{ $portfolio['name'] }} — {{ $portfolio['title'] }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=syne:400,500,600,700|dm-sans:300,400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="mesh-bg min-h-screen">
    <div class="fixed inset-0 grid-pattern pointer-events-none z-0"></div>

    {{-- Navigation --}}
    <header id="nav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300 [&.scrolled]:bg-surface/80 [&.scrolled]:backdrop-blur-xl [&.scrolled]:border-b [&.scrolled]:border-white/5">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#home" class="font-display font-bold text-lg tracking-tight">
                <span class="gradient-text">{{ explode(' ', $portfolio['name'])[0] }}</span><span class="text-white/40">.</span>
            </a>

            <nav id="nav-desktop" class="hidden md:flex items-center gap-8">
                @foreach(['about' => 'About', 'skills' => 'Skills', 'experience' => 'Experience', 'projects' => 'Projects', 'contact' => 'Contact'] as $id => $label)
                    <a href="#{{ $id }}" data-section="{{ $id }}" class="nav-link">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="hidden md:block">
                <a href="#contact" class="btn-primary text-xs !px-5 !py-2.5">Hire Me</a>
            </div>

            <button id="nav-toggle" type="button" class="md:hidden w-10 h-10 flex flex-col items-center justify-center gap-1.5" aria-label="Menu">
                <span class="w-5 h-0.5 bg-white transition"></span>
                <span class="w-5 h-0.5 bg-white transition"></span>
            </button>
        </div>

        <div id="nav-mobile" class="md:hidden hidden border-t border-white/5 bg-surface/95 backdrop-blur-xl px-6 py-4 space-y-3">
            @foreach(['about' => 'About', 'skills' => 'Skills', 'experience' => 'Experience', 'projects' => 'Projects', 'contact' => 'Contact'] as $id => $label)
                <a href="#{{ $id }}" data-section="{{ $id }}" class="block nav-link py-2">{{ $label }}</a>
            @endforeach
            <a href="#contact" class="btn-primary w-full text-center mt-2">Hire Me</a>
        </div>
    </header>

    <main class="relative z-10">
        @yield('content')
    </main>

    <footer class="relative z-10 border-t border-white/5 py-8">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-white/40">
            <p>&copy; {{ date('Y') }} {{ $portfolio['name'] }}. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="{{ $portfolio['github'] }}" target="_blank" rel="noopener" class="hover:text-white transition">GitHub</a>
                @if($portfolio['linkedin'])
                    <a href="{{ $portfolio['linkedin'] }}" target="_blank" rel="noopener" class="hover:text-white transition">LinkedIn</a>
                @endif
            </div>
        </div>
    </footer>
</body>
</html>
