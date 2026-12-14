<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $resolvedTitle = $pageTitle ?? 'TriGym - Tempat Fitness Modern, Kelas Grup & Membership';
        $resolvedDescription = $metaDescription ?? 'TriGym menyediakan fasilitas kebugaran modern, pilihan kelas latihan, dan paket membership fleksibel.';
        $resolvedCanonical = $canonicalUrl ?? url()->current();
    @endphp
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}">
    @if (!empty($metaRobots))
        <meta name="robots" content="{{ $metaRobots }}">
    @endif
    <link rel="canonical" href="{{ $resolvedCanonical }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

    <meta property="og:site_name" content="TriGym">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDescription }}">
    <meta property="og:url" content="{{ $resolvedCanonical }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Asap:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('src/output.css') }}" rel="stylesheet">

    <style>
        body { font-family: 'Asap', sans-serif; }
        .font-display { font-family: 'Anton', 'Impact', sans-serif; font-weight: 400; letter-spacing: 0.2px; }
        body {
            background-color: #C9EFFA;
            background-image: url('{{ asset('assets/BACKGROUND.png') }}');
            background-image: image-set(url('{{ asset('assets/BACKGROUND.webp') }}') type('image/webp'), url('{{ asset('assets/BACKGROUND.png') }}') type('image/png'));
            background-size: 100% auto;
            background-position: top center;
            background-repeat: no-repeat;
        }
        summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="{{ trim('text-black leading-relaxed antialiased ' . ($bodyClass ?? '')) }}">

@include('partials.header-' . ($header ?? 'home'))

@yield('content')

@include('partials.footer-' . ($footer ?? 'legal'))

@if (!empty($script))
    @include('partials.scripts.' . $script)
@endif
</body>
</html>
