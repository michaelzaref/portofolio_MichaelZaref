<!DOCTYPE html>
<html lang="en" class="no-js">
<script>document.documentElement.classList.replace('no-js','js');</script>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $portfolio['name'] }} — {{ $portfolio['title'] }}. {{ $portfolio['tagline'] }}">
    <title>{{ $portfolio['name'] }} — {{ $portfolio['title'] }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $portfolio['name'] }} — {{ $portfolio['title'] }}">
    <meta property="og:description" content="{{ $portfolio['tagline'] }}">
    <meta property="og:url" content="{{ $portfolio['site_url'] ?? url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $portfolio['name'] }} — {{ $portfolio['title'] }}">
    <meta name="twitter:description" content="{{ $portfolio['tagline'] }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=syne:500,600,700,800|dm-sans:400,500,600,700|ibm-plex-mono:400,500" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-google-analytics />

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Person",
        "name": "{{ $portfolio['name'] }}",
        "jobTitle": "{{ $portfolio['title'] }}",
        "url": "{{ $portfolio['site_url'] ?? url('/') }}",
        "email": "{{ $portfolio['email'] }}",
        @if(!empty($portfolio['phone']))"telephone": "{{ $portfolio['phone'] }}",@endif
        "sameAs": [
            "{{ $portfolio['github'] }}"
            @if($portfolio['linkedin']), "{{ $portfolio['linkedin'] }}"@endif
        ]
    }
    </script>
</head>
<body class="mesh-bg min-h-screen">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <div id="scroll-progress" class="scroll-progress" aria-hidden="true"></div>
    <div class="noise-overlay" aria-hidden="true"></div>
    <div id="nav-backdrop" class="nav-backdrop hidden" aria-hidden="true"></div>

    <header id="nav" class="fixed top-0 inset-x-0 z-50 transition-all duration-500 [&.scrolled]:bg-surface/90 [&.scrolled]:backdrop-blur-xl [&.scrolled]:border-b [&.scrolled]:border-border">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#home" class="group font-display text-xl font-semibold tracking-tight text-ink">
                {{ explode(' ', $portfolio['name'])[0] }}<span class="hero-accent-dot">.</span>
            </a>

            <nav id="nav-desktop" class="hidden md:flex items-center gap-8" aria-label="Primary">
                @foreach(['projects' => 'Work', 'about' => 'About', 'experience' => 'Experience', 'contact' => 'Contact'] as $id => $label)
                    <a href="#{{ $id }}" data-section="{{ $id }}" class="nav-link">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="hidden md:flex items-center gap-4">
                <a href="{{ $portfolio['github'] }}" target="_blank" rel="noopener noreferrer" class="text-muted transition hover:text-ink" aria-label="GitHub (opens in new tab)">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A8.341 8.341 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                </a>
                @if(!empty($portfolio['resume_url']) && $portfolio['resume_url'] !== '#')
                    <a href="{{ $portfolio['resume_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline text-xs !px-5 !py-2.5 hidden lg:inline-flex">Download CV</a>
                @endif
                <a href="#contact" class="btn-primary text-xs !px-5 !py-2.5">Work with me</a>
            </div>

            <button id="nav-toggle" type="button" class="md:hidden w-11 h-11 flex flex-col items-center justify-center gap-1.5" aria-label="Open menu" aria-controls="nav-mobile" aria-expanded="false">
                <span class="w-5 h-0.5 bg-ink transition-all duration-300"></span>
                <span class="w-5 h-0.5 bg-ink transition-all duration-300"></span>
            </button>
        </div>

        <nav id="nav-mobile" class="md:hidden hidden border-t border-border bg-surface/95 backdrop-blur-2xl px-6 py-4 space-y-1 relative z-50" aria-label="Mobile">
            @foreach(['projects' => 'Work', 'about' => 'About', 'experience' => 'Experience', 'contact' => 'Contact'] as $id => $label)
                <a href="#{{ $id }}" data-section="{{ $id }}" class="block nav-link py-3 px-2 rounded-lg hover:bg-white/70 min-h-[44px] flex items-center">{{ $label }}</a>
            @endforeach
            <div class="flex gap-3 pt-3 border-t border-border mt-2">
                <a href="{{ $portfolio['github'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline flex-1 text-center text-xs !py-2.5">GitHub</a>
                @if($portfolio['linkedin'])
                    <a href="{{ $portfolio['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline flex-1 text-center text-xs !py-2.5">LinkedIn</a>
                @endif
            </div>
            @if(!empty($portfolio['resume_url']) && $portfolio['resume_url'] !== '#')
                <a href="{{ $portfolio['resume_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline w-full text-center mt-2">Download CV</a>
            @endif
            <a href="#contact" data-section="contact" class="btn-primary w-full text-center mt-3">Work with me</a>
        </nav>
    </header>

    <main id="main-content" class="relative z-10 pb-24 md:pb-0" tabindex="-1">
        @yield('content')
    </main>

    <footer class="relative z-10 border-t border-border py-12">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8 mb-10">
                <div>
                    <p class="font-display text-2xl font-semibold text-ink">
                        {{ explode(' ', $portfolio['name'])[0] }}<span class="hero-accent-dot">.</span>
                    </p>
                    <p class="text-sm text-muted mt-2">{{ $portfolio['title'] }}</p>
                </div>
                <nav class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted" aria-label="Footer">
                    @foreach(['projects' => 'Work', 'about' => 'About', 'experience' => 'Experience', 'contact' => 'Contact'] as $id => $label)
                        <a href="#{{ $id }}" class="hover:text-ink transition">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="flex items-center gap-3 md:justify-end">
                    <a href="{{ $portfolio['github'] }}" target="_blank" rel="noopener noreferrer" class="flex h-10 w-10 items-center justify-center rounded-xl border border-border text-muted transition hover:border-accent/40 hover:text-ink" aria-label="GitHub">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A8.341 8.341 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                    </a>
                    @if($portfolio['linkedin'])
                        <a href="{{ $portfolio['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="flex h-10 w-10 items-center justify-center rounded-xl border border-border text-muted transition hover:border-accent/40 hover:text-ink" aria-label="LinkedIn">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 114.126 0 2.063 2.063 0 01-2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                    @endif
                    <a href="mailto:{{ $portfolio['email'] }}" class="flex h-10 w-10 items-center justify-center rounded-xl border border-border text-muted transition hover:border-accent/40 hover:text-ink" aria-label="Email">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </a>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-border text-sm text-muted">
                <p>&copy; {{ date('Y') }} {{ $portfolio['name'] }}.</p>
                <a href="#home" class="hover:text-ink transition">Back to top ↑</a>
            </div>
        </div>
    </footer>

    <div id="mobile-cta" class="mobile-cta" aria-hidden="true">
        <a href="#contact" data-section="contact" class="btn-primary w-full text-center">Work with me</a>
    </div>

    <button id="back-to-top" type="button" class="back-to-top" aria-label="Back to top" aria-hidden="true">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
    </button>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>
    <x-analytics-events />
</body>
</html>
