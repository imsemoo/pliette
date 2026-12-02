{{-- Page title block: the title, the fold, and a lede ($slot). --}}
@props(['title'])
<header {{ $attributes->class('pl-pagehead') }}>
  <h1 class="pl-pagehead__title">{{ $title }}</h1>
  <x-pl.fold />
  @if (trim($slot) !== '')<p class="pl-pagehead__lede">{{ $slot }}</p>@endif
</header>
