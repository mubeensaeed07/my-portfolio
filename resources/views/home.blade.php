@extends('layout')

@section('content')
<section class="hero" data-zone="choice">
    @if ($me['hero_photo'])
        <div class="figure"><img id="figure" src="{{ asset($me['hero_photo']) }}" alt="{{ $me['full_name'] }}" fetchpriority="high" draggable="false"></div>
    @endif
    <div class="hero-copy wrap">
        <div class="lines">
            <p data-for="build">{{ $me['hero']['build'] }}</p>
            <p data-for="air">{{ $me['hero']['air'] }}</p>
        </div>
        <div class="hero-actions">
            <div class="switch" role="group" aria-label="Choose a side">
                <button type="button" data-set="build" aria-pressed="true">Engineer</button>
                <button type="button" data-set="air" aria-pressed="false">Influencer</button>
            </div>
            <a class="link" data-for="build" href="#work">See my projects</a>
            <a class="link" data-for="air" href="#social">See my videos</a>
        </div>
    </div>
    <h1 class="name" id="name"><span>{{ $me['display_name'][0] }}</span> <span>{{ $me['display_name'][1] }}</span></h1>
</section>

<section class="about wrap" data-zone="choice" aria-label="About">
    <div class="swap">
        <img class="portrait" data-side-for="build" src="{{ asset($me['photo']) }}" alt="{{ $me['full_name'] }}" width="288" height="384">
        <img class="portrait" data-side-for="air" src="{{ asset($me['photo_influencer']) }}" alt="{{ $me['social_name'] }}" width="288" height="384">
    </div>
    <div class="swap">
        <p class="about-text" data-side-for="build">{{ $me['about'] }}</p>
        <p class="about-text" data-side-for="air">{{ $me['about_influencer'] }}</p>
    </div>
</section>

<section class="work wrap" id="work" data-zone="build">
    <h2>Projects</h2>
    <div class="deck">
        @foreach ($me['projects'] as $project)
            <article class="card" style="--i: {{ $loop->index }}">
                <div class="card-body">
                    <div class="card-text">
                        <p class="kind">{{ $project['kind'] }}</p>
                        <h3><a href="{{ route('project', $project['slug']) }}">{{ $project['title'] }}</a></h3>
                        <p class="summary">{{ $project['summary'] }}</p>
                        <ul class="chips">@foreach ($project['stack'] as $tool)<li>{{ $tool }}</li>@endforeach</ul>
                        <span class="link" aria-hidden="true">Open project</span>
                    </div>
                    <div class="shot" data-tilt style="view-transition-name: shot-{{ $project['slug'] }}">
                        @include('partials.shot')
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="social" id="social" data-zone="air">
    <div class="wrap social-head">
        <div>
            <h2>{{ $me['social_name'] }}</h2>
            <p class="summary">{{ $me['social_intro'] }}</p>
        </div>
        <div class="arrows">
            <button type="button" data-reel="-1" aria-label="Previous video"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" data-reel="1" aria-label="Next video"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
    </div>
    <div class="reels" id="reels" tabindex="0" role="region" aria-label="Videos, scrolls sideways">
        @foreach ($me['posts'] as $post)
            <div class="reel">
                <div class="reel-in">
                    @if ($post['video'] ?? null)
                        <video src="{{ asset($post['video']) }}" poster="{{ asset($post['image']) }}" aria-label="{{ $post['title'] }}" playsinline muted loop preload="none"></video>
                        <button type="button" class="play" aria-label="Play {{ $post['title'] }} with sound"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="i-play" d="M8 5v14l11-7z"/><path class="i-pause" d="M7 5h4v14H7zM13 5h4v14h-4z"/></svg></button>
                    @elseif ($post['image'] ?? null)
                        <img src="{{ asset($post['image']) }}" alt="" loading="lazy" draggable="false">
                    @else
                        @include('partials.poster', ['art' => $post['art'] ?? 'desk'])
                    @endif
                    <div class="reel-text">
                        <strong>{{ $post['title'] }}</strong>
                        @if ($post['url'] ?? null)<a href="{{ $post['url'] }}" target="_blank" rel="noopener" draggable="false">Watch on Instagram</a>@endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <ul class="channels wrap">
        @foreach ($me['socials'] as $social)
            @if ($social['url'])
                <li><a href="{{ $social['url'] }}" target="_blank" rel="me noopener"><b>{{ $social['name'] }}</b><span>{{ $social['audience'] ?? 'Follow' }}</span></a></li>
            @elseif (! app()->isProduction())
                <li><div><b>{{ $social['name'] }}</b><span>Link not set</span></div></li>
            @endif
        @endforeach
    </ul>
    <p class="wrap promote"><a class="btn" href="#contact">Promote your product with me</a></p>
</section>

<section class="jobs wrap" id="experience" data-zone="build">
    <h2>Experience</h2>
    @foreach ($me['experience'] as $job)
        <article>
            <p class="when">{{ $job['when'] }}</p>
            <div><h3>{{ $job['place'] }}</h3><p>{{ $job['role'] }}</p></div>
            <ul>@foreach ($job['points'] as $point)<li>{{ $point }}</li>@endforeach</ul>
        </article>
    @endforeach
</section>

<section class="skills wrap" id="skills" data-zone="build">
    <div class="readout" aria-live="polite">
        <h2>Skills</h2>
        <p id="skill-text"><strong>Press a key</strong> <span>Point at one, tap it, or type its first letter.</span></p>
    </div>
    <div class="board">
        @foreach ($me['stack'] as $skill)
            <button type="button" class="key" style="--w: {{ $skill['w'] }}" data-use="{{ $skill['use'] }}"><span>{{ $skill['name'] }}</span></button>
        @endforeach
    </div>
</section>

<section class="contact wrap" id="contact" data-zone="choice">
    <div>
        <h2>Need something built or promoted?</h2>
        <p class="summary">Tell me about your website, app or service. Email me, or message the team on WhatsApp.</p>
        @php($social = collect($me['socials'])->pluck('url', 'name'))
        <ul class="icons">
            <li><a href="{{ $social['Instagram'] }}" target="_blank" rel="me noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5.2"/><circle cx="12" cy="12" r="4.1"/><circle class="dot" cx="17.1" cy="6.9" r="1.2"/></svg></a></li>
            <li><a href="{{ $social['Facebook'] }}" target="_blank" rel="me noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="solid" d="M13.6 21.5v-8.2h2.8l.45-3.3H13.6V7.9c0-.95.27-1.6 1.65-1.6h1.75V3.35A23 23 0 0 0 14.45 3.2c-2.55 0-4.3 1.55-4.3 4.4V10H7.3v3.3h2.85v8.2z"/></svg></a></li>
        </ul>
    </div>
    <div class="reach">
        <a href="mailto:{{ $me['contact']['email'] }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.8" y="5" width="18.4" height="14" rx="2.5"/><path d="M3.5 7l8.5 6.2L20.500 7"/></svg>
            <span><small>Email</small><b>{{ $me['contact']['email'] }}</b></span>
        </a>
        <a href="https://wa.me/{{ preg_replace('/\D/', '', $me['contact']['whatsapp']) }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.2 20.800l1.300-4.500A9 9 0 1 1 8 19.700z"/><path class="solid" d="M8.900 7.400c.4 0 .6.100.8.600l.6 1.500c.1.300 0 .6-.2.800l-.5.6c.7 1.400 1.700 2.300 3.100 2.900l.7-.8c.2-.3.500-.3.800-.2l1.500.7c.4.200.5.400.5.700 0 1.300-1.200 2.200-2.400 2.100-3.500-.300-6.500-3.300-6.800-6.600-.1-1.200.8-2.300 1.900-2.300z"/></svg>
            <span><small>WhatsApp, {{ $me['contact']['whatsapp_name'] }}</small><b>{{ $me['contact']['whatsapp'] }}</b></span>
        </a>
    </div>
</section>
@endsection
