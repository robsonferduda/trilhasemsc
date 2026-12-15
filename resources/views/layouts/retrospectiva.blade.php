<!DOCTYPE html>
<html lang="pt-br">
<head>
    @php
      $metaTitle = trim($__env->yieldContent('pageTitle')) ?: 'Retrospectiva | Trilhas em SC';
      $metaDescription = trim($__env->yieldContent('description')) ?: 'Retrospectiva de trilhas em Santa Catarina.';
      $metaCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
      $metaImage = trim($__env->yieldContent('metaImage')) ?: asset('img/apple-icon.png');
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="noindex,nofollow">
    <link rel="canonical" href="{{ $metaCanonical }}">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $metaCanonical }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:width" content="1080">
    <meta property="og:image:height" content="1920">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <title>{{ $metaTitle }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon/favicon-32x32.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <style>
        body { margin: 0; background: #0f1c17; color: #e7f0ea; font-family: Montserrat, Arial, sans-serif; }
        .retro-topo { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 20px; }
        .retro-topo a { color: #fff; text-decoration: none; font-weight: 700; }
        .retro-topo img { height: 36px; width: 36px; border-radius: 50%; }
        .retro-corpo { max-width: 720px; margin: 0 auto; padding: 0 16px 40px; }
        .retro-corpo h1 { font-size: 1.4rem; margin: 0 0 8px; text-align: center; }
        .retro-corpo .lead { text-align: center; color: #c5d4cb; margin-bottom: 8px; }
    </style>
</head>
<body>
    <header class="retro-topo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('img/logo/logo_circular.png') }}" alt="Trilhas em SC">
            Trilhas em SC
        </a>
        <a href="{{ url('login') }}">Entrar</a>
    </header>
    <main class="retro-corpo">
        @yield('content')
    </main>
    @yield('script')
</body>
</html>
