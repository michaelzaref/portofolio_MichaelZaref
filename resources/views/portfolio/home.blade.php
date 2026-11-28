@extends('layouts.portfolio')

@section('content')
    {{-- Hero: brand-first, one composition --}}
    <section id="home" class="relative min-h-[100svh] flex flex-col justify-center pt-16 overflow-hidden">
        <div class="hero-monogram" aria-hidden="true">MZ</div>
        <div class="max-w-6xl mx-auto px-6 py-16 md:py-20 w-full relative z-[1]">
            <p class="section-num animate-fade-up mb-5">Software engineer · Cairo</p>
            <h1 class="hero-brand animate-fade-up">
                {{ explode(' ', $portfolio['name'])[0] }}<span class="hero-accent-dot">.</span>
            </h1>
            <p class="mt-6 md:mt-8 font-display text-xl md:text-3xl font-semibold tracking-tight text-ink max-w-3xl animate-fade-up-delay leading-snug">
                Backend systems, full-stack products &amp; automation that ship.
            </p>
            <p class="mt-5 text-base md:text-lg text-muted leading-relaxed max-w-2xl animate-fade-up-delay">
                {{ $portfolio['tagline'] }}
            </p>
            <div class="mt-10 flex flex-wrap items-center gap-3 animate-fade-up-delay-2">
                <a href="#projects" class="btn-primary">View projects</a>
                <a href="#contact" class="btn-outline">Let's talk</a>
                @if(!empty($portfolio['resume_url']) && $portfolio['resume_url'] !== '#')
                    <a href="{{ $portfolio['resume_url'] }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-muted hover:text-accent transition underline-offset-4 hover:underline px-2 min-h-[44px] inline-flex items-center">Download CV</a>
                @endif
            </div>
            <p class="mt-8 text-sm text-muted animate-fade-up-delay-3">
                {{ $portfolio['availability'] ?? 'Open to opportunities' }}
                @if(!empty($portfolio['hero_stack']))
                    <span class="mx-2 text-ink/20">·</span>
                    <span class="font-mono text-xs tracking-wide">{{ implode(' · ', $portfolio['hero_stack']) }}</span>
                @endif
            </p>
        </div>
    </section>

    {{-- Impact strip (below first viewport) --}}
    <section class="stat-strip" aria-label="Impact metrics">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
            @foreach($portfolio['stats'] as $stat)
                <div class="stat-strip-item">
                    <p class="stat-strip-value" data-counter="{{ $stat['value'] }}">0</p>
                    <p class="stat-strip-label">{{ $stat['label'] }}</p>
                </div>
            @endforeach
            <div class="stat-strip-item col-span-2 md:col-span-1">
                <p class="stat-strip-value font-display text-2xl md:text-3xl leading-tight">Ship</p>
                <p class="stat-strip-label">APIs, apps &amp; automation for live products</p>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="border-b border-border bg-white/70 py-12" aria-label="How I work">
        <div class="max-w-6xl mx-auto px-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6">
            @foreach([
                ['01', 'Listen', 'Understand the product problem and constraints.'],
                ['02', 'Shape', 'Architecture, API contracts, and clear scope.'],
                ['03', 'Build', 'Ship production backends, apps, and automation.'],
                ['04', 'Harden', 'Performance, security, and maintainable code.'],
            ] as [$n, $t, $d])
                <div class="story-step">
                    <span class="section-num">{{ $n }}</span>
                    <div>
                        <p class="font-display text-xl font-semibold text-ink">{{ $t }}</p>
                        <p class="text-sm text-muted mt-1.5 leading-relaxed">{{ $d }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Projects (primary) --}}
    <section id="projects" class="py-20 md:py-28 bg-surface-elevated/60">
        <div class="max-w-6xl mx-auto px-6">
            <div class="reveal mb-12 md:mb-16 max-w-3xl">
                <p class="section-num mb-4">Selected work</p>
                <h2 class="font-display text-[clamp(2rem,5vw,3.4rem)] font-semibold leading-[1.08] tracking-tight text-ink">
                    Work that ships to production
                </h2>
                <p class="mt-5 text-lg text-muted leading-relaxed">
                    Platforms, e-commerce, gaming APIs, and automation — built end to end.
                </p>
            </div>

            <div class="space-y-8 md:space-y-10">
                @foreach($portfolio['projects'] as $index => $project)
                    @php
                        $href = $project['url'] ?: ($project['github'] ?: null);
                        $flip = $index % 2 === 1;
                    @endphp
                    <div class="reveal cz-card group {{ $flip ? 'cz-card--flip' : '' }}">
                        <div class="cz-card-media">
                            <div class="cz-card-media-inner {{ empty($project['image']) && empty($project['logo']) ? 'cz-card-media-inner--empty' : '' }}">
                                @if(!empty($project['image']))
                                    <img
                                        src="{{ $project['image'] }}"
                                        alt="{{ $project['title'] }} project preview"
                                        class="cz-card-shot"
                                        width="960"
                                        height="600"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @elseif(!empty($project['logo']))
                                    <img
                                        src="{{ $project['logo'] }}"
                                        alt="{{ $project['title'] }} logo"
                                        class="cz-card-logo"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <div class="cz-card-fallback-block">
                                        <span class="cz-card-fallback">{{ $project['industry'] ?? 'Project' }}</span>
                                        <span class="cz-card-fallback-title">{{ $project['title'] }}</span>
                                    </div>
                                @endif

                                @if(!empty($project['logo']) && !empty($project['image']))
                                    <div class="cz-card-logo-badge">
                                        <img src="{{ $project['logo'] }}" alt="{{ $project['title'] }} logo" width="48" height="48" loading="lazy" decoding="async">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="cz-card-body">
                            @if(!empty($project['category']))
                                <p class="cz-card-category">{{ $project['category'] }}</p>
                            @endif
                            <h3 class="cz-card-title">
                                @if($href)
                                    <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" class="cz-card-title-link">{{ $project['title'] }}</a>
                                @else
                                    {{ $project['title'] }}
                                @endif
                            </h3>
                            @if(!empty($project['outcome']))
                                <p class="cz-card-outcome">{{ $project['outcome'] }}</p>
                            @endif
                            <p class="cz-card-copy">{{ $project['description'] }}</p>
                            <div class="cz-card-meta">
                                @if(!empty($project['industry']))
                                    <span class="cz-card-industry">{{ $project['industry'] }}</span>
                                @endif
                                @if(!empty($project['status']))
                                    <span class="{{ match($project['status'] ?? '') { 'Live' => 'status-live', default => 'status-private' } }}">{{ $project['status'] }}</span>
                                @endif
                                @if(!empty($project['year']))
                                    <span>{{ $project['year'] }}</span>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-2 mt-5">
                                @foreach($project['tags'] as $tagName)
                                    <span class="chip">{{ $tagName }}</span>
                                @endforeach
                            </div>
                            <div class="cz-card-actions">
                                @if($project['url'])
                                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="cz-card-cta">
                                        View live project <span aria-hidden="true">↗</span>
                                    </a>
                                @endif
                                @if($project['github'])
                                    <a href="{{ $project['github'] }}" target="_blank" rel="noopener noreferrer" class="cz-card-cta cz-card-cta--secondary">
                                        Source <span aria-hidden="true">↗</span>
                                    </a>
                                @endif
                                @if(!$project['url'] && !$project['github'] && ($project['status'] ?? '') === 'Private')
                                    <span class="cz-card-cta cz-card-cta--muted">Private / NDA</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- About + skills --}}
    <section id="about" class="py-20 md:py-28">
        <div class="max-w-6xl mx-auto px-6">
            <div class="reveal mb-10 md:mb-12">
                <p class="section-num mb-3">About</p>
                <h2 class="section-title mb-4">A builder who ships systems that last</h2>
            </div>

            <div class="grid lg:grid-cols-12 gap-6 lg:gap-8">
                <div class="reveal lg:col-span-7 gradient-border p-8 md:p-10">
                    @if(!empty($portfolio['highlights']))
                        <ul class="highlight-list space-y-3 mb-8">
                            @foreach($portfolio['highlights'] as $highlight)
                                <li>{{ $highlight }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <p class="text-muted leading-relaxed text-lg">{{ $portfolio['about'] }}</p>
                </div>
                <div class="lg:col-span-5 space-y-4">
                    @foreach($portfolio['services'] as $service)
                        <div class="reveal glass-card-hover p-6">
                            <h3 class="font-display text-xl text-ink mb-2">{{ $service['title'] }}</h3>
                            <p class="text-sm text-muted leading-relaxed">{{ $service['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            @php $skillGroups = collect($portfolio['skills'])->groupBy('category'); @endphp
            <div class="reveal mt-12 md:mt-14" id="skills">
                <p class="section-num mb-4">Expertise</p>
                <h3 class="font-display text-2xl md:text-3xl text-ink mb-8">Skills &amp; tools</h3>
                <div class="grid sm:grid-cols-2 gap-6 md:gap-8">
                    @foreach($skillGroups as $category => $skills)
                        <div class="glass-card p-6">
                            <h4 class="font-mono text-xs font-medium tracking-[0.16em] uppercase text-accent mb-4">{{ $category }}</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($skills as $skill)
                                    <span class="chip chip--solid">{{ $skill['name'] }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Experience --}}
    <section id="experience" class="py-20 md:py-28 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="reveal mb-12 md:mb-14">
                <p class="section-num mb-3">Career</p>
                <h2 class="section-title">Work experience</h2>
            </div>

            <div class="relative ml-3">
                <div class="timeline-line" aria-hidden="true"></div>
                <div class="space-y-8">
                    @foreach($portfolio['experience'] as $job)
                        <div class="reveal relative pl-10">
                            <div class="timeline-dot" aria-hidden="true"></div>
                            <div class="glass-card p-6 md:p-8">
                                <p class="section-num mb-2">{{ $job['period'] }}</p>
                                <h3 class="font-display text-2xl text-ink">{{ $job['role'] }}</h3>
                                <p class="text-muted text-sm mb-4">{{ $job['company'] }}</p>
                                @if(!empty($job['highlights']))
                                    <ul class="highlight-list space-y-2">
                                        @foreach($job['highlights'] as $highlight)
                                            <li class="text-sm">{{ $highlight }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted leading-relaxed max-w-2xl">{{ $job['description'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if(!empty($portfolio['education']))
                <div class="reveal mt-14 md:mt-16" id="education">
                    <p class="section-num mb-3">Education</p>
                    <h3 class="font-display text-2xl md:text-3xl text-ink mb-8">Studies</h3>
                    <div class="grid md:grid-cols-2 gap-5">
                        @foreach($portfolio['education'] as $edu)
                            <div class="glass-card p-6 md:p-8">
                                <p class="section-num mb-2">{{ $edu['period'] }}</p>
                                <h4 class="font-display text-xl text-ink mb-2">{{ $edu['degree'] }}</h4>
                                <p class="text-muted text-sm mb-3">{{ $edu['school'] }}</p>
                                @if(!empty($edu['detail']))
                                    <p class="text-muted text-sm leading-relaxed">{{ $edu['detail'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-20 md:py-28">
        <div class="max-w-6xl mx-auto px-6">
            <div class="reveal cta-band mb-14 md:mb-16">
                <p class="section-num mb-3">Next</p>
                <h2 class="font-display text-2xl md:text-4xl text-ink mb-3">Have a project in mind?</h2>
                <p class="text-muted mb-6 max-w-lg mx-auto">Tell me what you're building — I'll help shape and ship it.</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
                <div class="reveal">
                    <p class="section-num mb-3">Contact</p>
                    <h2 class="section-title mb-5">Let's work together</h2>
                    <p class="text-muted leading-relaxed mb-8 text-lg">
                        Have a project or opportunity? Send a note — I usually reply within a day or two.
                    </p>
                    <div class="space-y-3">
                        <div class="flex items-center gap-4 glass-card-hover p-5">
                            <div class="min-w-0">
                                <p class="section-num mb-1">Email</p>
                                <a href="mailto:{{ $portfolio['email'] }}" class="font-medium text-ink hover:text-accent transition break-all">{{ $portfolio['email'] }}</a>
                            </div>
                            <button type="button" id="copy-email" data-email="{{ $portfolio['email'] }}" class="ms-auto shrink-0 rounded-full border border-border px-3 py-2 text-xs text-muted hover:text-ink min-h-[44px]" aria-label="Copy email">Copy</button>
                        </div>
                        @if(!empty($portfolio['phone']))
                            <a href="tel:{{ preg_replace('/\s+/', '', $portfolio['phone']) }}" class="flex items-center gap-4 glass-card-hover p-5">
                                <div>
                                    <p class="section-num mb-1">Phone</p>
                                    <p class="font-medium text-ink">{{ $portfolio['phone'] }}</p>
                                </div>
                            </a>
                        @endif
                        @if($portfolio['linkedin'])
                            <a href="{{ $portfolio['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 glass-card-hover p-5">
                                <div>
                                    <p class="section-num mb-1">LinkedIn</p>
                                    <p class="font-medium text-ink">Connect with me</p>
                                </div>
                            </a>
                        @endif
                        <a href="{{ $portfolio['github'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 glass-card-hover p-5">
                            <div>
                                <p class="section-num mb-1">GitHub</p>
                                <p class="font-medium text-ink">{{ trim(parse_url($portfolio['github'], PHP_URL_PATH) ?: 'GitHub', '/') }}</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="reveal gradient-border p-8 md:p-10">
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm" role="status">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="contact-form" action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label for="contact-name" class="section-num mb-2 block">Name</label>
                            <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required autocomplete="name" class="input-field" placeholder="Your name">
                        </div>
                        <div>
                            <label for="contact-email" class="section-num mb-2 block">Email</label>
                            <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required autocomplete="email" class="input-field" placeholder="you@email.com">
                        </div>
                        <div>
                            <label for="contact-message" class="section-num mb-2 block">Project</label>
                            <textarea id="contact-message" name="message" rows="5" required maxlength="2000" aria-describedby="char-count" class="input-field resize-none" placeholder="Tell me about your idea...">{{ old('message') }}</textarea>
                            <p id="char-count" class="char-count">0 / 2000</p>
                        </div>
                        <button type="submit" class="btn-primary w-full">Send message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
