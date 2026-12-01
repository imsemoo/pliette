{{--
  A logo file from brand/logo, inline. The surrounding link or region names it, so the SVG is hidden
  from assistive tech. $suffix keeps the clip-path ids unique when the logo appears more than once.
--}}
@props(['file', 'suffix'])
@php
    $svg = file_get_contents(base_path("brand/logo/{$file}.svg"));
    $svg = preg_replace('#<title>.*?</title>#s', '', $svg);
    $svg = preg_replace('/ role="img" aria-label="[^"]*"/', ' aria-hidden="true" focusable="false"', $svg, 1);
    $svg = preg_replace('/\bid="([^"]+)"/', 'id="$1-' . $suffix . '"', $svg);
    $svg = preg_replace('/url\(#([^)]+)\)/', 'url(#$1-' . $suffix . ')', $svg);
@endphp
{!! trim($svg) !!}
