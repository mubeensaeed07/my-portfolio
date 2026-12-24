@extends('layout')
@section('title', $project['title'].' by '.$me['first_name'].' '.$me['last_name'])
@section('description', $project['summary'])

@section('content')
<article class="case wrap" data-zone="build">
    <header>
        <p class="kind">{{ $project['kind'] }}</p>
        <h1>{{ $project['title'] }}</h1>
        <p class="lead">{{ $project['summary'] }}</p>
        @if (($project['live'] ?? null) || ($project['code'] ?? null))
            <p class="case-links">
                @if ($project['live'] ?? null)<a class="btn" href="{{ $project['live'] }}" target="_blank" rel="noopener">Visit the site</a>@endif
                @if ($project['code'] ?? null)<a class="link" href="{{ $project['code'] }}" target="_blank" rel="noopener">View the code</a>@endif
            </p>
        @endif
    </header>
    <div class="shot shot-large" style="view-transition-name: shot-{{ $project['slug'] }}">@include('partials.shot')</div>
    <dl>
        @foreach ($project['details'] as $label => $text)
            <div><dt>{{ $label }}</dt><dd>{{ $text }}</dd></div>
        @endforeach
        <div><dt>Built with</dt><dd><ul class="chips">@foreach ($project['stack'] as $tool)<li>{{ $tool }}</li>@endforeach</ul></dd></div>
    </dl>
    @if ($next)
        <a class="next" href="{{ route('project', $next['slug']) }}"><span>Next project</span><b>{{ $next['title'] }}</b></a>
    @endif
</article>
@endsection
