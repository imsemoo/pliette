{{--
  Page shell. $artifact = true renders the body only (the claude.ai preview wraps its own document);
  every other caller, Laravel included, gets the full document.
--}}
@php
    $artifact = $artifact ?? false;
    $locale = app()->getLocale();
    $rtl = in_array($locale, ['ar']);
    // the language's strings for the page scripts (Laravel JSON translations; English is the key, so English needs none)
    $jsLang = $locale === 'en' || !is_file(lang_path("$locale.json")) ? new stdClass : json_decode(file_get_contents(lang_path("$locale.json")));
@endphp
@unless ($artifact)
<!doctype html>
<html lang="{{ $locale }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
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
<meta property="og:url" content="{{ $canonical }}">
@endisset
@foreach ($alternates ?? [] as $lang => $href)
<link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
@endforeach
@isset($alternates['en'])
<link rel="alternate" hreflang="x-default" href="{{ $alternates['en'] }}">
@endisset
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:site_name" content="Pliette">
<meta property="og:locale" content="{{ $locale === 'ar' ? 'ar_EG' : 'en_GB' }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
@isset($ogImage)
{{-- 1200 x 630, drawn by build/make-og.py; a styled image, and labelled as one on the card --}}
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $title }}">
<meta name="twitter:card" content="summary_large_image">
@endisset
<meta name="theme-color" content="#2A0F16">
<link rel="icon" href="{{ asset('brand/pliette-mark.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap">
@if ($locale === 'ar')
{{-- Arabic pages: Amiri carries the display voice of Instrument Serif, Almarai the text and the data --}}
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Almarai:wght@300;400;700&display=swap">
@else
{{-- Arabic appears on English pages only as the language link, so only its six letters are fetched, without blocking first paint --}}
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Almarai:wght@400&text=%D8%A7%D9%84%D8%B9%D8%B1%D8%A8%D9%8A%D8%A9&display=swap" media="print" onload="this.media='all'">
@endif
<link rel="stylesheet" href="{{ asset('css/pliette.css') }}">
@stack('styles')
{{-- plT(text) and plN(text, n) translate the page scripts' own words, the way __() and trans_choice() do in the views --}}
<script>window.PL_T={!! json_encode($jsLang, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};window.PL_LOCALE="{{ $locale }}";window.plT=function(k,r){var s=window.PL_T[k]||k;if(r)for(var x in r)s=s.split(':'+x).join(r[x]);return s};window.plN=function(k,n,r){var l=window.PL_T[k]||k,p=l.split('|'),c=null,m,i;for(i=0;i<p.length;i++){if((m=/^\s*\{(\d+)\}\s*([\s\S]*)$/.exec(p[i]))&&+m[1]===n){c=m[2];break}if((m=/^\s*\[(\d+),\s*(\d+|\*)\]\s*([\s\S]*)$/.exec(p[i]))&&n>=+m[1]&&(m[2]==='*'||n<=+m[2])){c=m[3];break}}if(c===null)c=p[n===1?0:Math.min(1,p.length-1)];r=r||{};r.count=n;for(var x in r)c=c.split(':'+x).join(r[x]);return c.trim()};</script>
@stack('head')
@unless ($artifact)
</head>
<body>
@endunless
<a class="pl-skip" href="#top">{{ __('Skip to content') }}</a>
@yield('body')
@stack('scripts')
@unless ($artifact)
</body>
</html>
@endunless
