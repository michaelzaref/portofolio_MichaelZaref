@extends('layouts.portfolio')

@section('content')
    {{-- Hero --}}
    <section id="home" class="min-h-screen flex items-center pt-16">
        <div class="max-w-6xl mx-auto px-6 py-20 w-full">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <p class="section-label animate-fade-up mb-4">Portfolio</p>
                    <h1 class="font-display text-5xl md:text-6xl lg:text-7xl font-bold leading-[1.05] animate-fade-up">
                        Hi, I'm<br>
                        <span class="gradient-text">{{ $portfolio['name'] }}</span>
                    </h1>
                    <p class="mt-6 text-xl text-white/60 leading-relaxed max-w-lg animate-fade-up-delay">
                        {{ $portfolio['title'] }} — {{ $portfolio['tagline'] }}
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4 animate-fade-up-delay-2">
                        <a href="#projects" class="btn-primary">
                            View My Work
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="#contact" class="btn-outline">Get In Touch</a>
                    </div>
                    <div class="mt-14 flex gap-10 animate-fade-up-delay-2">
                        @foreach($portfolio['stats'] as $stat)
                            <div>
                                <p class="font-display text-3xl font-bold gradient-text">{{ $stat['value'] }}</p>
                                <p class="text-xs text-white/40 mt-1 uppercase tracking-wider">{{ $stat['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative hidden lg:flex justify-center animate-fade-up-delay">
                    <div class="relative w-80 h-80">
                        <div class="absolute inset-0 rounded-full bg-gradient-to-br from-accent/30 to-glow/20 blur-3xl"></div>
                        <div class="relative w-full h-full rounded-3xl glass-card flex items-center justify-center overflow-hidden">
                            <div class="text-center p-8">
                                <div class="w-32 h-32 mx-auto rounded-2xl bg-gradient-to-br from-accent to-glow flex items-center justify-center font-display text-4xl font-bold text-white mb-6 shadow-[0_0_60px_-10px_rgba(99,102,241,0.6)]">
                                    {{ collect(explode(' ', $portfolio['name']))->map(fn($w) => $w[0])->join('') }}
                                </div>
                                <p class="font-display font-semibold text-lg">{{ $portfolio['name'] }}</p>
                                <p class="text-sm text-accent-light mt-1">{{ $portfolio['title'] }}</p>
                                <p class="text-xs text-white/40 mt-3 flex items-center justify-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Available for work
                                </p>
                            </div>
                        </div>
                        <div class="absolute -top-4 -right-4 glass-card px-4 py-2 text-xs font-medium">
                            Laravel Expert
                        </div>
                        <div class="absolute -bottom-4 -left-4 glass-card px-4 py-2 text-xs font-medium">
                            Full Stack
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <p class="section-label mb-3">About Me</p>
            <h2 class="section-title mb-12">Building digital products<br>that make an impact</h2>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="md:col-span-2 glass-card p-8 md:p-10">
                    <p class="text-white/70 leading-relaxed text-lg">{{ $portfolio['about'] }}</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @foreach(['Laravel', 'PHP', 'MySQL', 'Tailwind', 'Filament', 'Git'] as $tag)
                            <span class="px-4 py-1.5 rounded-full text-xs font-medium border border-white/10 bg-white/5 text-white/60">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="space-y-4">
                    @foreach($portfolio['services'] as $service)
                        <div class="glass-card-hover p-6">
                            <div class="w-10 h-10 rounded-xl bg-accent/20 flex items-center justify-center mb-4">
                                @if($service['icon'] === 'code')
                                    <svg class="w-5 h-5 text-accent-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                                @elseif($service['icon'] === 'cart')
                                    <svg class="w-5 h-5 text-accent-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                @else
                                    <svg class="w-5 h-5 text-accent-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2"/></svg>
                                @endif
                            </div>
                            <h3 class="font-display font-semibold mb-2">{{ $service['title'] }}</h3>
                            <p class="text-sm text-white/50">{{ $service['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Skills --}}
    <section id="skills" class="py-24 bg-surface-elevated/50">
        <div class="max-w-6xl mx-auto px-6">
            <p class="section-label mb-3">Expertise</p>
            <h2 class="section-title mb-12">Skills & Technologies</h2>

            <div class="grid sm:grid-cols-2 gap-6">
                @foreach($portfolio['skills'] as $skill)
                    <div class="glass-card p-6" data-animate>
                        <div class="flex justify-between items-center mb-3">
                            <span class="font-medium">{{ $skill['name'] }}</span>
                            <span class="text-sm text-accent-light">{{ $skill['level'] }}%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-fill" style="width: {{ $skill['level'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Experience --}}
    <section id="experience" class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <p class="section-label mb-3">Career</p>
            <h2 class="section-title mb-12">Work Experience</h2>

            <div class="relative border-l border-white/10 ml-3 space-y-10">
                @foreach($portfolio['experience'] as $job)
                    <div class="relative pl-8">
                        <div class="timeline-dot"></div>
                        <p class="text-xs text-accent-light font-medium uppercase tracking-wider mb-1">{{ $job['period'] }}</p>
                        <h3 class="font-display text-xl font-semibold">{{ $job['role'] }}</h3>
                        <p class="text-white/50 text-sm mb-3">{{ $job['company'] }}</p>
                        <p class="text-white/60 leading-relaxed max-w-2xl">{{ $job['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Projects --}}
    <section id="projects" class="py-24 bg-surface-elevated/50">
        <div class="max-w-6xl mx-auto px-6">
            <p class="section-label mb-3">Portfolio</p>
            <h2 class="section-title mb-12">Featured Projects</h2>

            <div class="grid md:grid-cols-2 gap-6">
                @foreach($portfolio['projects'] as $project)
                    <article class="glass-card-hover p-8 flex flex-col {{ ($project['featured'] ?? false) ? 'md:col-span-1' : '' }}">
                        @if($project['featured'] ?? false)
                            <span class="self-start px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider bg-accent/20 text-accent-light mb-4">Featured</span>
                        @endif
                        <h3 class="font-display text-2xl font-bold mb-3">{{ $project['title'] }}</h3>
                        <p class="text-white/55 leading-relaxed flex-1">{{ $project['description'] }}</p>
                        <div class="flex flex-wrap gap-2 mt-6">
                            @foreach($project['tags'] as $tag)
                                <span class="px-3 py-1 rounded-lg text-xs bg-white/5 text-white/50 border border-white/5">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <div class="flex gap-4 mt-6 pt-6 border-t border-white/5">
                            @if($project['url'])
                                <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="text-sm font-medium text-accent-light hover:text-white transition flex items-center gap-1.5">
                                    Live Demo
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            @endif
                            @if($project['github'])
                                <a href="{{ $project['github'] }}" target="_blank" rel="noopener" class="text-sm font-medium text-white/50 hover:text-white transition flex items-center gap-1.5">
                                    Source Code
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A8.341 8.341 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16">
                <div>
                    <p class="section-label mb-3">Contact</p>
                    <h2 class="section-title mb-6">Let's work together</h2>
                    <p class="text-white/55 leading-relaxed mb-10">
                        Have a project in mind or want to discuss an opportunity? Send me a message and I'll respond as soon as possible.
                    </p>
                    <div class="space-y-4">
                        <a href="mailto:{{ $portfolio['email'] }}" class="flex items-center gap-4 glass-card p-4 hover:border-accent/30 transition group">
                            <div class="w-10 h-10 rounded-xl bg-accent/20 flex items-center justify-center group-hover:bg-accent/30 transition">
                                <svg class="w-5 h-5 text-accent-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-white/40">Email</p>
                                <p class="font-medium">{{ $portfolio['email'] }}</p>
                            </div>
                        </a>
                        <a href="{{ $portfolio['github'] }}" target="_blank" rel="noopener" class="flex items-center gap-4 glass-card p-4 hover:border-accent/30 transition group">
                            <div class="w-10 h-10 rounded-xl bg-accent/20 flex items-center justify-center group-hover:bg-accent/30 transition">
                                <svg class="w-5 h-5 text-accent-light" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A8.341 8.341 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-white/40">GitHub</p>
                                <p class="font-medium">@michaelzaref</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="glass-card p-8 md:p-10">
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="text-xs text-white/40 uppercase tracking-wider mb-2 block">Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="input-field" placeholder="Your name">
                            @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="text-xs text-white/40 uppercase tracking-wider mb-2 block">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="input-field" placeholder="you@email.com">
                            @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="text-xs text-white/40 uppercase tracking-wider mb-2 block">Message</label>
                            <textarea name="message" rows="5" required class="input-field resize-none" placeholder="Tell me about your project...">{{ old('message') }}</textarea>
                            @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="btn-primary w-full">
                            Send Message
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
