{{-- One of the 16 brand icons, inline so it takes the text colour. Decorative: the control around it carries the name. --}}
@props(['name'])
<svg class="pl-icon" viewBox="0 0 24 24" aria-hidden="true">{!! preg_replace('#^.*?<svg[^>]*>|</svg>\s*$#s', '', file_get_contents(base_path("brand/icons/{$name}.svg"))) !!}</svg>
