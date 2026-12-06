<!DOCTYPE html>
<html lang="pt-br">
<head>
    @php
      $metaTitle = trim($__env->yieldContent('pageTitle')) ?: 'Radar de Trilhas em Santa Catarina';
      $metaDescription = trim($__env->yieldContent('description')) ?: 'Alertas, interdições e lugares citados em notícias sobre trilhas em Santa Catarina.';
      $metaCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
      $metaImage = trim($__env->yieldContent('metaImage')) ?: asset('img/apple-icon.png');
      $metaKeywords = trim($__env->yieldContent('keywords')) ?: 'radar trilhas sc, interdição trilha, defesa civil sc';
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ $metaCanonical }}">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $metaCanonical }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <title>{{ $metaTitle }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon/favicon-32x32.png') }}">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/radar.css') }}?v={{ date('YmdHi') }}">
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5H3D7W9');</script>
</head>
<body class="radar-body">
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5H3D7W9" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <div class="radar-shell">
        @yield('content')
    </div>
</body>
</html>
