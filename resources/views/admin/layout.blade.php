<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') · Administration OPTINOV</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
@php $r = request()->route()?->getName() ?? ''; $u = auth()->user(); @endphp
<div class="shell">
  <aside class="side">
    <div class="brand">
      <a href="{{ route('admin.dashboard') }}" class="logo"><img src="{{ asset('logo-optinov.png') }}" alt="OPTINOV"></a>
      <small>Espace d'administration</small>
    </div>
    <nav class="nav">
      <a href="{{ route('admin.dashboard') }}" class="{{ $r === 'admin.dashboard' ? 'on' : '' }}"><x-icon name="dashboard"/>Tableau de bord</a>
      <div class="grp">Contenus</div>
      <a href="{{ route('admin.realisations.index') }}" class="{{ str_starts_with($r, 'admin.realisations') ? 'on' : '' }}"><x-icon name="briefcase"/>Réalisations</a>
      <a href="{{ route('admin.articles.index') }}" class="{{ str_starts_with($r, 'admin.articles') ? 'on' : '' }}"><x-icon name="file"/>Articles du blog</a>
      <a href="{{ route('admin.prestations.index') }}" class="{{ $r === 'admin.prestations.index' ? 'on' : '' }}"><x-icon name="layers"/>Prestations &amp; offres</a>
      <a href="{{ route('admin.clients.index') }}" class="{{ $r === 'admin.clients.index' ? 'on' : '' }}"><x-icon name="building"/>Clients</a>
      <a href="{{ route('admin.temoignages.index') }}" class="{{ $r === 'admin.temoignages.index' ? 'on' : '' }}"><x-icon name="quote"/>Témoignages</a>
      <div class="grp">Relation client</div>
      <a href="{{ route('admin.messages.index') }}" class="{{ str_starts_with($r, 'admin.messages') ? 'on' : '' }}"><x-icon name="mail"/>Messages @if($nbNouveaux)<span class="badge">{{ $nbNouveaux }}</span>@endif</a>
      <a href="{{ route('admin.abonnes.index') }}" class="{{ str_starts_with($r, 'admin.abonnes') ? 'on' : '' }}"><x-icon name="send"/>Abonnés &amp; lettre</a>
      @can('admin')
      <div class="grp">Paramètres</div>
      <a href="{{ route('admin.utilisateurs.index') }}" class="{{ $r === 'admin.utilisateurs.index' ? 'on' : '' }}"><x-icon name="shield"/>Utilisateurs</a>
      @endcan
    </nav>
    <div class="me">
      <div class="avatar">{{ $u->initiales }}</div>
      <div><b>{{ $u->nom_complet }}</b><span>{{ $u->role->lib_Role }}</span></div>
      <form method="post" action="{{ route('admin.logout') }}">@csrf<button title="Se déconnecter"><x-icon name="logout"/></button></form>
    </div>
  </aside>
  <div class="main">
    <header class="top">
      <div class="crumbs">Administration <span style="margin:0 6px">/</span> <b>@yield('title')</b></div>
      <label class="search"><x-icon name="search" size="16"/><input placeholder="Rechercher…"></label>
      <a class="iconbtn" href="{{ route('admin.messages.index', ['statut' => 'nouveau']) }}" title="Nouveaux messages"><x-icon name="bell"/>@if($nbNouveaux)<i></i>@endif</a>
      <a class="site" href="https://optinov-agence.christkangah14.workers.dev/" target="_blank"><x-icon name="external" size="16"/>Voir le site</a>
    </header>
    <main class="content">
      @if(session('ok'))<div class="flash"><x-icon name="check"/>{{ session('ok') }}</div>@endif
      @yield('content')
    </main>
  </div>
</div>
</body>
</html>
