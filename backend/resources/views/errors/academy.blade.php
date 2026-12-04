<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Evolvia Academy</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('filament.favicons')
    <link rel="stylesheet" href="{{ asset('assets/fonts/academy.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/error.css') }}">
</head>
<body>
<main>
    <a class="brand" href="{{ url('/admin') }}"><img src="{{ asset('assets/logo.png') }}" alt="Evolvia"><span>Evolvia Academy</span></a>
    <p class="code">@yield('code')</p>
    <h1>@yield('title')</h1>
    <p>@yield('message')</p>
    <nav aria-label="Recovery options">
        @if (auth()->check() && ! auth()->user()->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')))
            <form method="POST" action="{{ route('academy.switch-account') }}">
                @csrf
                <button type="submit">Sign in with another account</button>
            </form>
        @else
            <a class="button" href="{{ url('/admin') }}">Go to administration</a>
        @endif
        <a href="{{ rtrim(config('app.frontend_url'), '/') }}/dashboard">Go to my learning</a>
        @auth
            @if (auth()->user()->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')))
                <form method="POST" action="{{ route('academy.switch-account') }}">@csrf<button class="secondary" type="submit">Sign out</button></form>
            @endif
        @endauth
    </nav>
</main>
@include('filament.footer')
</body>
</html>
