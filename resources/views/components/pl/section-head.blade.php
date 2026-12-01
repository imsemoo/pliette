{{-- Section heading: the drawn rule, the title, an optional "see all" link and an optional intro line (the slot). --}}
@props(['id', 'title', 'link' => null, 'linkLabel' => null])
<div class="hm-head">
  <div class="hm-rule"></div>
  <div class="hm-head__row"><h2 class="hm-head__title" id="{{ $id }}">{!! $title !!}</h2>@if ($link)<a class="hm-link" href="{{ $link }}">{{ $linkLabel }} <x-pl.icon name="arrow" /></a>@endif</div>
  @if ($slot->isNotEmpty())<p class="hm-head__text">{{ $slot }}</p>@endif
</div>
