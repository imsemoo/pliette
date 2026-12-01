{{--
  Page shell. $artifact = true renders the body only (the claude.ai preview wraps its own document);
  every other caller, Laravel included, gets the full document.
--}}
@php($artifact = $artifact ?? false)
@unless ($artifact)
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@endunless
<title>{{ $artifact ? 'Pliette Home' : $title }}</title>
@if ($artifact)
<meta name="claude:viewport-fit-sides" content="cover">
@endif
<meta name="description" content="{{ $description }}">
@isset($canonical)
<link rel="canonical" href="{{ $canonical }}">
@endisset
<meta property="og:type" content="website">
<meta property="og:site_name" content="Pliette">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta name="theme-color" content="#2A0F16">
<link rel="icon" href="{{ asset('brand/pliette-mark.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap">
{{-- Arabic appears on this page only as the language link, so only its six letters are fetched, without blocking first paint --}}
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Readex+Pro:wght@400&text=%D8%A7%D9%84%D8%B9%D8%B1%D8%A8%D9%8A%D8%A9&display=swap" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('css/pliette.css') }}">
@stack('styles')
@stack('head')
@unless ($artifact)
</head>
<body>
@endunless
<a class="pl-skip" href="#top">Skip to content</a>
@yield('body')
@stack('scripts')
@unless ($artifact)
</body>
</html>
@endunless
