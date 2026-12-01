<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'OPTINOV')</title>
<meta name="description" content="@yield('description')">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="@yield('title', 'OPTINOV')">
<meta property="og:description" content="@yield('description')">
<meta property="og:locale" content="fr_CI">
<meta name="theme-color" content="#0f1e3d">
<script>document.documentElement.classList.add('js')</script>
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu principal</a>
@if (View::getSection('header') === 'pros-cards')
    @include('site.partials.header-pros-cards')
@else
    @include('site.partials.header')
@endif

@if (session('formulaire'))
    <div class="flash" role="status"><div class="container"><p class="form-alert form-alert--ok">{{ session('formulaire.message') }}</p></div></div>
@endif
@if ($errors->any())
    <div class="flash" role="alert"><div class="container"><p class="form-alert form-alert--error"><strong>Message non envoyé.</strong> {{ $errors->first() }}</p></div></div>
@endif

<main id="contenu">
@yield('contenu')
</main>

@include('site.partials.footer')
@include('site.partials.cookies')
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
