<!DOCTYPE html>
<html lang="en" data-mode="build" data-side="build">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $me['first_name'].' '.$me['last_name'].', '.lcfirst($me['role']))</title>
    <meta name="description" content="@yield('description', $me['about'])">
    <meta property="og:title" content="@yield('title', $me['first_name'].' '.$me['last_name'])">
    <meta property="og:description" content="@yield('description', $me['about'])">
    <meta name="theme-color" content="#07102b">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%232f5bff'/%3E%3Cpath d='M12 9l12 7-12 7z' fill='%23fff'/%3E%3C/svg%3E">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>
    <header class="nav">
        <a class="nav-name" href="{{ route('home') }}">{{ $me['display_name'][0] }}<span> {{ $me['display_name'][1] }}</span></a>
        <nav aria-label="Main">
            <a href="{{ route('home') }}#work">Work</a>
            <a href="{{ route('home') }}#social">Social</a>
            <a href="{{ route('home') }}#skills">Skills</a>
            <a href="{{ route('home') }}#contact">Contact</a>
        </nav>
    </header>
    <main id="main">@yield('content')</main>
    <footer class="foot wrap">
        <p>© {{ date('Y') }} {{ $me['full_name'] }}</p>
        <a href="#main">Back to top</a>
    </footer>
</body>
</html>
