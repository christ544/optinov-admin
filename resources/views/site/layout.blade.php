<!doctype html>
<html lang="fr" class="inter_4a4f7444-module__UHjWDq__variable playfair_display_9da51f57-module__aVIaSG__variable">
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
<meta name="theme-color" content="#0F1E3D">
<meta name="robots" content="index, follow">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="preload" href="{{ asset('fonts/83afe278b6a6bb3c-s.p.2bn3s6zvc0dyp.woff2') }}" as="font" crossorigin type="font/woff2">
<link rel="preload" href="{{ asset('fonts/ad85ec941b4c8b5c-s.p.0hcpo7hwkj_b3.woff2') }}" as="font" crossorigin type="font/woff2">
{{-- Feuille de style d'origine du site OPTINOV (design conservé à l'identique) --}}
<link rel="stylesheet" href="{{ asset('css/optinov.css') }}?v={{ filemtime(public_path('css/optinov.css')) }}">
{{-- Compléments : contenus lus dans la base (fiches réalisation/article, clients) --}}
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
    <div class="flash" role="status"><div class="container"><p class="form-alert form-alert--ok" data-show>{{ session('formulaire.message') }}</p></div></div>
@endif
@if ($errors->any())
    <div class="flash" role="alert"><div class="container"><p class="form-alert form-alert--error" data-show><strong>Message non envoyé.</strong> {{ $errors->first() }}</p></div></div>
@endif

<main id="contenu">
@yield('contenu')
</main>

@include('site.partials.footer')
@include('site.partials.cookies')
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
