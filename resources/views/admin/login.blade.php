<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion · Administration OPTINOV</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-wrap">
  <form class="login" method="post" action="{{ route('admin.login') }}">
    @csrf
    <div class="lg"><img src="{{ asset('logo-optinov.png') }}" alt="OPTINOV"><small>COMMUNICATION • MARKETING • DIGITAL • IA</small></div>
    <div class="f">
      <label for="email">E-mail <span class="req">*</span></label>
      <input class="in" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
      @error('email')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="f">
      <label for="password">Mot de passe <span class="req">*</span></label>
      <input class="in" id="password" type="password" name="password" required>
    </div>
    <div class="f"><button class="btn btn-dark">Se connecter</button></div>
  </form>
</div>
</body>
</html>
